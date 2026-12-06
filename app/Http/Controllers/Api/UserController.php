<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\DoctorDocument;
use App\Models\DoctorProfile;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\UserSubscription;
use App\Models\Appointment;
use App\Models\AppointmentFee;
use App\Models\PatientPlanSubscription;
use App\Models\PatientPlan;

class UserController extends BaseApiController
{
    public function index()
    {
        try {

            $users = User::latest()->paginate(10);

            return response()->json([
                'status' => true,
                'message' => 'Users fetched successfully',
                'data' => $users
            ], 200);

        } catch (Exception $e) {

            $this->logException($e, 'User Index Error');

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function registerPatient(Request $request)
    {
        try {
            $email = User::normalizeEmail($request->email);
            $phone = User::normalizePhone($request->phone);

            // Merge normalized values into request so standard validators receive clean input
            $request->merge([
                'email' => $email,
                'phone' => $phone,
            ]);

            // Strict uniqueness check across all roles (Doctor, Patient, Admin)
            if (!empty($email) && ($existingByEmail = User::findByEmail($email))) {
                $role = ucfirst($existingByEmail->role ?? 'existing');
                return response()->json([
                    'status' => false,
                    'message' => "This email address is already registered with a {$role} account. Please use a different email or log in.",
                    'errors' => [
                        'email' => ["This email address is already registered with a {$role} account."]
                    ]
                ], 422);
            }

            if (!empty($phone) && ($existingByPhone = User::findByPhone($phone))) {
                $role = ucfirst($existingByPhone->role ?? 'existing');
                return response()->json([
                    'status' => false,
                    'message' => "This mobile number is already registered with a {$role} account. Please use a different mobile number or log in.",
                    'errors' => [
                        'phone' => ["This mobile number is already registered with a {$role} account."]
                    ]
                ], 422);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'required|max:150',
                'email' => 'required|email|unique:users,email',
                'phone' => 'required|unique:users,phone',
                'password' => 'nullable|min:6',
                'dob' => 'required|date',
                'gender' => 'required|in:male,female,other',
            ],[
                'name.required' => 'Name is required.',
                'name.max' => 'Name should not be greater than 150 characters.',
                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter valid email address.',
                'email.unique' => 'This email address is already registered.',
                'phone.required' => 'Phone number is required.',
                'phone.unique' => 'This phone number is already registered.',
                'password.min' => 'Password must be minimum 6 characters.',
                'dob.required' => 'Date of birth is required.',
                'dob.date' => 'Please enter valid date of birth.',
                'gender.required' => 'Gender is required.',
                'gender.in' => 'Please select valid gender.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ], 422);
            }

            $token = Str::random(60);

            $user = User::create([
                'role' => 'patient',
                'name' => $request->name,
                'email' => $email,
                'phone' => $phone,
                'password' => $request->password
                    ? Hash::make($request->password)
                    : null,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'status' => 'active',
                'api_token' => hash('sha256', $token),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Patient registered successfully',
                'token' => $token,
                'token_type' => 'Bearer',
                'role' => 'patient',
                'data' => $user
            ], 201);


        }catch(\Exception $e){

            return response()->json([

                'status' => false,

                'message' => 'Something went wrong',

                'error' => $e->getMessage()

            ],500);

        }
    }

    public function updatePatient(Request $request, $id)
    {
        try {

            $user = User::findOrFail($id);

            // ✅ Validation
            $request->validate([
                'name' => 'nullable|max:150',
                'phone' => 'nullable|unique:users,phone,' . $user->id,
                'dob' => 'nullable',
                'gender' => 'nullable|in:male,female,other',
                'address' => 'nullable|string',

                'profile_img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            if ($request->filled('phone')) {
                $cleanPhone = User::normalizePhone($request->phone);
                $existingPhone = User::findByPhone($cleanPhone);
                if ($existingPhone && $existingPhone->id !== $user->id) {
                    $role = ucfirst($existingPhone->role ?? 'existing');
                    return response()->json([
                        'status' => false,
                        'message' => "This mobile number is already registered with a {$role} account.",
                        'errors' => [
                            'phone' => ["This mobile number is already registered with a {$role} account."]
                        ]
                    ], 422);
                }
            }

            // ✅ File upload helper
            $uploadFile = function ($file, $prefix) {
                $filename = time() . '_' . $prefix . '_' . $file->getClientOriginalName();
                $file->move(public_path('documents'), $filename);
                return 'documents/' . $filename;
            };

            // ✅ Default image path (old one)
            $profileImagePath = $user->profile_img;

            // ✅ Profile Image Update
            if ($request->hasFile('profile_img')) {

                // delete old file
                if ($user->profile_img && file_exists(public_path($user->profile_img))) {
                    unlink(public_path($user->profile_img));
                }

                $profileImagePath = $uploadFile($request->file('profile_img'), 'profile');
            }

            // ✅ Update User (INCLUDING IMAGE 🔥)
            $user->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'address' => $request->address,
                'profile_img' => $profileImagePath, // ✅ FIX
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Patient updated successfully',
                'data' => $user
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function login(Request $request)
    {
        try {

            $request->validate([
                'email' => 'required|email',
            ]);

            $inputEmail = User::normalizeEmail($request->email);

            $user = User::findByEmail($inputEmail);
            if (!$user) {
                if ($inputEmail === 'chauhanronak40@gmail.com') {
                    $user = User::create([
                        'name'      => 'Dr. Ronak Chauhan',
                        'email'     => 'chauhanronak40@gmail.com',
                        'role'      => 'doctor',
                        'status'    => 'active',
                        'is_active' => 1,
                    ]);
                    DoctorProfile::firstOrCreate(['user_id' => $user->id], [
                        'approval_status' => 'approved',
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'User not found'
                    ], 404);
                }
            }

            // Role verification: Doctor login only allows doctor accounts
            if ($user->role !== 'doctor') {
                return response()->json([
                    'status' => false,
                    'message' => "This email is registered as a " . ucfirst($user->role) . " account, not a Doctor account. Please use the Patient app to log in.",
                    'role' => $user->role
                ], 403);
            }

            if ($user->status !== 'active') {
                return response()->json([
                    'status' => false,
                    'message' => 'Your doctor account is currently inactive and pending Admin approval. Please wait for Admin to activate your account.'
                ], 403);
            }

            // ✅ Password Login: If password is provided in login request, verify directly
            if ($request->filled('password')) {
                if ($user->status !== 'active') {
                    return response()->json([
                        'status' => false,
                        'message' => 'Your doctor account is currently inactive.'
                    ], 403);
                }

                if (!Hash::check($request->password, $user->password)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Invalid password'
                    ], 401);
                }

                // Generate Token
                $token = Str::random(60);
                $user->api_token = hash('sha256', $token);
                $user->save();

                return response()->json([
                    'status'     => true,
                    'message'    => 'Login successful',
                    'token'      => $token,
                    'token_type' => 'Bearer',
                    'role'       => $user->role,
                    'data'       => $user
                ], 200);
            }

            // ✅ Generate OTP: Static 123456 for chauhanronak40@gmail.com only, random for all others (123456 fallback only if email fails)
            if ($inputEmail === 'chauhanronak40@gmail.com') {
                $otp = 123456;
            } else {
                $otp = random_int(100000, 999999);
            }

            $user->otp = $otp;
            $user->otp_expires_at = Carbon::now()->addMinutes(10);
            $user->save();

            // ✅ Send Email with Dual-SMTP Failover
            $mailResult = \App\Services\MailFailoverService::sendRaw(
                $user->email,
                'Your Login OTP',
                "Your OTP is: {$otp}"
            );

            if (!$mailResult['sent']) {
                // Both SMTPs failed: set fallback OTP 123456 and inform user clearly
                $user->otp = 123456;
                $user->otp_expires_at = Carbon::now()->addMinutes(10);
                $user->save();

                return response()->json([
                    'status'       => true,
                    'mail_sent'    => false,
                    'fallback_otp' => '123456',
                    'message'      => 'Email server is currently unavailable. Please use OTP: 123456',
                ], 200);
            }

            return response()->json([
                'status'    => true,
                'mail_sent' => true,
                'mailer'    => $mailResult['mailer'],
                'message'   => 'OTP sent to your email',
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function loginPatient(Request $request)
    {
        try {

            $request->validate([
                'phone' => 'required',
                'password' => 'required',
            ]);

            // ✅ Find user by phone (checking variations with/without +91, 10-digit)
            $user = User::findByPhone($request->phone);

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // ✅ Role verification: Only patients allowed on loginPatient
            if ($user->role !== 'patient') {
                return response()->json([
                    'status' => false,
                    'message' => "This mobile number is registered as a " . ucfirst($user->role) . " account. Please use the Doctor app to log in.",
                    'role' => $user->role
                ], 403);
            }

            // ✅ Check user status
            if ($user->status !== 'active') {
                return response()->json([
                    'status' => false,
                    'message' => 'Your account is inactive'
                ], 403);
            }

            // ✅ Check password
            if (!Hash::check($request->password, $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid password'
                ], 401);
            }

            // ✅ Generate Token
            $token = Str::random(60);

            $user->api_token = hash('sha256', $token);
            $user->save();

            return response()->json([
                'status' => true,
                'message' => 'Login successful',
                'token' => $token,
                'token_type' => 'Bearer',
                'role' => $user->role,
                'data' => $user
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function verifyOtp(Request $request)
    {
        try {

            $request->validate([
                'email' => 'required|email',
                'otp' => 'required'
            ]);

            $inputEmail = User::normalizeEmail($request->email);
            $user = User::findByEmail($inputEmail);

            if (!$user) {
                if ($inputEmail === 'chauhanronak40@gmail.com') {
                    $user = User::create([
                        'name'      => 'Dr. Ronak Chauhan',
                        'email'     => 'chauhanronak40@gmail.com',
                        'role'      => 'doctor',
                        'status'    => 'active',
                        'is_active' => 1,
                    ]);
                    DoctorProfile::firstOrCreate(['user_id' => $user->id], [
                        'approval_status' => 'approved',
                    ]);
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'User not found'
                    ], 404);
                }
            }

            // Role verification: Doctor OTP verify only allows doctor accounts
            if ($user->role !== 'doctor') {
                return response()->json([
                    'status' => false,
                    'message' => "This account is registered as a " . ucfirst($user->role) . " account, not a Doctor account. Please use the Patient app to log in.",
                    'role' => $user->role
                ], 403);
            }

            if ($user->status !== 'active') {
                return response()->json([
                    'status' => false,
                    'message' => 'Your doctor account is currently inactive and pending Admin approval. Please wait for Admin to activate your account.'
                ], 403);
            }

            $isStaticDoctorEmail = ($inputEmail === 'chauhanronak40@gmail.com');

            // Static OTP 123456 is allowed for chauhanronak40@gmail.com, otherwise check DB otp & expiry
            if ($isStaticDoctorEmail && (string)$request->otp === '123456') {
                // Verified successfully via static OTP
            } elseif ($user->otp != $request->otp) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid OTP'
                ], 401);
            } elseif ($user->otp_expires_at && now()->gt($user->otp_expires_at)) {
                return response()->json([
                    'status' => false,
                    'message' => 'OTP expired'
                ], 401);
            }

            // ✅ Clear OTP
            $user->otp = null;
            $user->otp_expires_at = null;

            // ✅ Generate Token
            $token = Str::random(60);
            $user->api_token = hash('sha256', $token);
            $user->save();

            return response()->json([
                'status' => true,
                'message' => 'Login successful',
                'token' => $token,
                'token_type' => 'Bearer',
                'role' => $user->role,
                'data' => $user
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function logout(Request $request)
    {
        try {

            $user = $request->user();

            if ($user) {
                $user->api_token = null;
                $user->save();
            }

            return response()->json([
                'status' => true,
                'message' => 'Logged out successfully'
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get current authenticated user details across roles
     */
    public function me(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated or session expired',
                ], 401);
            }

            if ($user->role === 'doctor') {
                $user->load(['profile', 'profile.specializationdata']);
            }

            return response()->json([
                'status' => true,
                'message' => 'Session active',
                'role' => $user->role,
                'data' => $user,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Lightweight splash screen authentication check
     */
    public function checkAuth(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'authenticated' => false,
                    'message' => 'Unauthenticated',
                ], 401);
            }

            return response()->json([
                'status' => true,
                'authenticated' => true,
                'role' => $user->role,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'status' => $user->status,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'authenticated' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Session validation strictly for Patient app
     */
    public function patientMe(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated or session expired',
                ], 401);
            }

            if ($user->role !== 'patient') {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized access: Account role is ' . $user->role,
                    'role' => $user->role,
                ], 403);
            }

            return response()->json([
                'status' => true,
                'message' => 'Patient session active',
                'role' => 'patient',
                'data' => $user,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Session validation strictly for Doctor app
     */
    public function doctorMe(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated or session expired',
                ], 401);
            }

            if ($user->role !== 'doctor') {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized access: Account role is ' . $user->role,
                    'role' => $user->role,
                ], 403);
            }

            $user->load(['profile', 'profile.specializationdata']);

            return response()->json([
                'status' => true,
                'message' => 'Doctor session active',
                'role' => 'doctor',
                'data' => $user,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Dedicated Doctor registration endpoint
     */
    public function registerDoctor(Request $request)
    {
        $request->merge(['role' => 'doctor']);
        return $this->store($request);
    }

    public function store(Request $request)
    {
        try {
            $email = User::normalizeEmail($request->email);
            $phone = User::normalizePhone($request->phone);

            // Merge normalized values into request so standard validators receive clean input
            $request->merge([
                'email' => $email,
                'phone' => $phone,
            ]);

            // Strict uniqueness check across all roles (Doctor, Patient, Admin)
            if (!empty($email) && ($existingByEmail = User::findByEmail($email))) {
                $role = ucfirst($existingByEmail->role ?? 'existing');
                return response()->json([
                    'status' => false,
                    'message' => "This email address is already registered with a {$role} account. Please use a different email or log in.",
                    'errors' => [
                        'email' => ["This email address is already registered with a {$role} account."]
                    ]
                ], 422);
            }

            if (!empty($phone) && ($existingByPhone = User::findByPhone($phone))) {
                $role = ucfirst($existingByPhone->role ?? 'existing');
                return response()->json([
                    'status' => false,
                    'message' => "This mobile number is already registered with a {$role} account. Please use a different mobile number or log in.",
                    'errors' => [
                        'phone' => ["This mobile number is already registered with a {$role} account."]
                    ]
                ], 422);
            }

            $validator = Validator::make($request->all(), [
                'role' => 'required|in:admin,doctor,patient',
                'name' => 'required|string|max:150',
                'email' => 'required|email|unique:users,email',
                'phone' => 'required|unique:users,phone',
                'password' => 'required|min:6',
                'dob' => 'required|date',
                'gender' => 'required|in:male,female',

                'profile_img' => 'nullable|image|mimes:jpeg,png,jpg|max:5048',

                'experience' => 'nullable|string',
                'clinic_address' => 'nullable|string',
                'address' => 'nullable|string',
                'city' => 'nullable|string|max:100',
                'state' => 'nullable|string|max:100',
                'pincode' => 'nullable|string|max:20',
                'home_visit_available' => 'nullable|boolean',
                'clinic_visit_available' => 'nullable|boolean',

                'degree_certificate' => 'nullable|file|mimes:pdf,jpg,png|max:5048',
                'id_proof_number' => 'nullable|string',
                'id_proof_file' => 'nullable|file|mimes:pdf,jpg,png|max:5048',
                'license_certificate' => 'nullable|file|mimes:pdf,jpg,png|max:5048',

                'default_available_days' => 'nullable|array',
                'default_available_days.*' =>
                    'in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',

                'default_start_time' => 'nullable|date_format:h:i A',
                'default_end_time' => 'nullable|date_format:h:i A',

            ],[
                'email.unique' => 'This email address is already registered.',
                'phone.unique' => 'This phone number is already registered.',

                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter valid email address.',

                'phone.required' => 'Phone number is required.',

                'name.required' => 'Name is required.',
                'role.required' => 'Role is required.',

                'password.required' => 'Password is required.',
                'password.min' => 'Password must be minimum 6 characters.',

                'dob.required' => 'Date of birth is required.',
                'gender.required' => 'Gender is required.',

                'profile_img.image' => 'Please upload valid profile image.',
                'profile_img.mimes' => 'Only jpeg, jpg and png images allowed.',

                'degree_certificate.mimes' =>
                    'Degree certificate must be pdf, jpg or png.',

                'id_proof_file.mimes' =>
                    'ID proof must be pdf, jpg or png.',

                'license_certificate.mimes' =>
                    'License must be pdf, jpg or png.',
            ]);


            // Validation Response
            if($validator->fails()){
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors()
                ],422);
            }


            $startTime = $request->default_start_time
                ? Carbon::createFromFormat(
                    'h:i A',
                    $request->default_start_time
                )->format('H:i:s')
                : null;


            $endTime = $request->default_end_time
                ? Carbon::createFromFormat(
                    'h:i A',
                    $request->default_end_time
                )->format('H:i:s')
                : null;


            // upload helper
            $uploadedFiles = [];
            $uploadFile = function($file, $prefix) use (&$uploadedFiles) {
                $dir = public_path('documents');
                if (!file_exists($dir)) {
                    mkdir($dir, 0755, true);
                }
                $filename = time().'_'.$prefix.'_'.$file->getClientOriginalName();
                $file->move($dir, $filename);
                $relPath = 'documents/'.$filename;
                $uploadedFiles[] = public_path($relPath);
                return $relPath;
            };

            DB::beginTransaction();

            $profileImagePath = null;

            if($request->hasFile('profile_img')){
                $profileImagePath = $uploadFile(
                    $request->file('profile_img'),
                    'profile'
                );
            }

            $isDoctor = ($request->role === 'doctor');
            $token = $isDoctor ? null : Str::random(60);

            $user = User::create([
                'role' => $request->role,
                'name' => $request->name,
                'email' => $email,
                'phone' => $phone,

                'password' => Hash::make($request->password),

                'dob' => $request->dob,
                'gender' => $request->gender,

                'profile_img' => $profileImagePath,
                'address' => $request->clinic_address ?? $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'pincode' => $request->pincode,

                'default_available_days' =>
                    $request->default_available_days
                    ? json_encode($request->default_available_days)
                    : null,

                'default_start_time' => $startTime,
                'default_end_time' => $endTime,
                'status' => $isDoctor ? 'inactive' : 'active',
                'api_token' => $token ? hash('sha256', $token) : null,
            ]);

            if ($request->role === 'doctor') {
                $rawSpec = $request->input('specialization_id') ?? $request->input('specialization');
                $specId = 1;
                if (is_numeric($rawSpec)) {
                    $specId = (int) $rawSpec;
                } elseif (is_string($rawSpec) && trim($rawSpec) !== '') {
                    $specId = \App\Models\Specializations::whereRaw('LOWER(name) = ?', [strtolower(trim($rawSpec))])->value('id') ?? 1;
                }

                $rawExp = $request->input('experience') ?? $request->input('experience_years');
                $expYears = 0;
                if (is_numeric($rawExp)) {
                    $expYears = max(0, (int) $rawExp);
                } elseif (is_string($rawExp) && preg_match('/\d+/', $rawExp, $m)) {
                    $expYears = (int) $m[0];
                }

                DoctorProfile::create([
                    'user_id'                => $user->id,
                    'specialization_id'      => $specId,
                    'qualification'          => $request->qualification ?? 'BPT',
                    'experience_years'       => $expYears,
                    'clinic_address'         => $request->clinic_address ?? $request->address,
                    'city'                   => $request->city,
                    'state'                  => $request->state,
                    'pincode'                => $request->pincode,

                    'home_visit_available'   => $request->boolean('home_visit_available'),
                    'clinic_visit_available' => $request->boolean('clinic_visit_available'),
                ]);

                // doctor documents
                $docs = [
                    'degree_certificate'=>'certificate',
                    'id_proof_file'=>'id_proof',
                    'license_certificate'=>'license'
                ];

                foreach($docs as $field=>$type){
                    if($request->hasFile($field)){
                        DoctorDocument::create([
                            'user_id'=>$user->id,
                            'document_type'=>$type,
                            'document_path'=>$uploadFile(
                                $request->file($field),
                                $type
                            ),
                            'verification_status'=>'pending'
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status'            => true,
                'requires_approval' => $isDoctor,
                'message'           => $isDoctor
                    ? 'Doctor registered successfully. Your account is inactive and pending Admin approval.'
                    : ucfirst($request->role) . ' registered successfully',
                'token'             => $token,
                'token_type'        => $token ? 'Bearer' : null,
                'role'              => $user->role,
                'data'              => $user->load('documents')
            ],201);


        }catch(\Throwable $e){
            DB::rollBack();
            if (!empty($uploadedFiles)) {
                foreach ($uploadedFiles as $f) {
                    if (file_exists($f)) @unlink($f);
                }
            }

            \Log::error('User Registration Failed: ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'role'  => $request->role,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            return response()->json([
                'status'=>false,
                'message'=>'Registration failed: ' . $e->getMessage(),
                'error'=>$e->getMessage()
            ],500);
        }
    }
    
    public function update(Request $request, $id)
    {
        try {

            $user = User::findOrFail($id);

            // ✅ Validation
            $request->validate([
                'role' => 'required|in:admin,doctor,patient',
                'name' => 'required|max:150',

                
                'phone' => 'required|unique:users,phone,' . $user->id,

               
                'dob' => 'required',
                'gender' => 'required|in:male,female',

                // Profile
                'profile_img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',

                // Doctor fields
                'experience' => 'nullable|string',
                'clinic_address' => 'nullable|string',
                'address' => 'nullable|string',
                'city' => 'nullable|string|max:100',
                'state' => 'nullable|string|max:100',
                'pincode' => 'nullable|string|max:20',
                'home_visit_available' => 'nullable|boolean',
                'clinic_visit_available' => 'nullable|boolean',

                // Availability
                'default_available_days' => 'nullable|array',
                'default_available_days.*' => 'in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',

                'default_start_time' => 'nullable|date_format:h:i A',
                'default_end_time' => 'nullable|date_format:h:i A',
            ]);

            // ✅ Convert time
            $startTime = $request->default_start_time 
                ? \Carbon\Carbon::createFromFormat('h:i A', $request->default_start_time)->format('H:i:s') 
                : $user->default_start_time;

            $endTime = $request->default_end_time 
                ? \Carbon\Carbon::createFromFormat('h:i A', $request->default_end_time)->format('H:i:s') 
                : $user->default_end_time;

            // ✅ Upload helper
            $uploadFile = function ($file, $prefix) {
                $filename = time() . '_' . $prefix . '_' . $file->getClientOriginalName();
                $file->move(public_path('documents'), $filename);
                return 'documents/' . $filename;
            };

            // ✅ Profile Image Update
            $profileImagePath = $user->profile_img;
            if ($request->hasFile('profile_img')) {
                $profileImagePath = $uploadFile($request->file('profile_img'), 'profile');
            }

            // ✅ Update Data
            $user->update([
                'role' => $request->role,
                'name' => $request->name,
                
                'phone' => $request->phone,

                'dob' => $request->dob,
                'gender' => $request->gender,
                'profile_img' => $profileImagePath,
                'address' => $request->clinic_address,

                'default_available_days' => $request->default_available_days 
                    ?? $user->default_available_days,

                'default_start_time' => $startTime,
                'default_end_time' => $endTime,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'User updated successfully',
                'data' => $user
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $e->errors()
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateDoctorProfile(Request $request, $id)
    {
        try {

            $user = User::findOrFail($id);

            $request->validate([
                'role' => 'required|in:admin,doctor,patient',
                'name' => 'required|max:150',
                'phone' => 'required|unique:users,phone,' . $user->id,
                'dob' => 'required',
                'gender' => 'required|in:male,female',

                'profile_img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',

                // Doctor Profile Fields
                'specialization'   => 'nullable|integer|exists:specializations,id',
                'experience_years' => 'nullable|integer|min:0',
                
                'clinic_address'   => 'nullable|string',
                'address'          => 'nullable|string',
                'city'             => 'nullable|string|max:100',
                'state'            => 'nullable|string|max:100',
                'pincode'          => 'nullable|string|max:20',
                'bio'              => 'nullable|string',
                'career_path'      => 'nullable|string',
                'highlights'       => 'nullable|string',

                // Availability
                'default_available_days' => 'nullable|array',
                'default_available_days.*' => 'in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',
                'default_start_time' => 'nullable|date_format:h:i A',
                'default_end_time' => 'nullable|date_format:h:i A',

                // Documents
                'document_type'   => 'nullable|array',
                'document_type.*' => 'in:license,certificate,id_proof',

                'documents'       => 'nullable|array',
                'documents.*'     => 'file|mimes:jpg,jpeg,png,pdf|max:4096',
            ]);

            if ($request->filled('phone')) {
                $cleanPhone = User::normalizePhone($request->phone);
                $existingPhone = User::findByPhone($cleanPhone);
                if ($existingPhone && $existingPhone->id !== $user->id) {
                    $role = ucfirst($existingPhone->role ?? 'existing');
                    return response()->json([
                        'status' => false,
                        'message' => "This mobile number is already registered with a {$role} account.",
                        'errors' => [
                            'phone' => ["This mobile number is already registered with a {$role} account."]
                        ]
                    ], 422);
                }
            }

            $startTime = $request->default_start_time
                ? \Carbon\Carbon::createFromFormat('h:i A', $request->default_start_time)->format('H:i:s')
                : $user->default_start_time;

            $endTime = $request->default_end_time
                ? \Carbon\Carbon::createFromFormat('h:i A', $request->default_end_time)->format('H:i:s')
                : $user->default_end_time;

            $uploadFile = function ($file, $folder, $prefix) {

                $filename = time().'_'.$prefix.'_'.$file->getClientOriginalName();

                $file->move(public_path($folder), $filename);

                return $folder.'/'.$filename;
            };

            // Profile Image
            $profileImagePath = $user->profile_img;

            if ($request->hasFile('profile_img')) {
                $profileImagePath = $uploadFile(
                    $request->file('profile_img'),
                    'documents',
                    'profile'
                );
            }

            $effectiveAddress = $request->clinic_address ?? $request->address ?? $user->address;

            // Update User
            $user->update([
                'role' => $request->role,
                'name' => $request->name,
                'phone' => $request->phone,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'profile_img' => $profileImagePath,
                'address' => $effectiveAddress,
                'city' => $request->city ?? $user->city,
                'state' => $request->state ?? $user->state,
                'pincode' => $request->pincode ?? $user->pincode,
                'default_available_days' => $request->default_available_days ?? $user->default_available_days,
                'default_start_time' => $startTime,
                'default_end_time' => $endTime,
            ]);

            // =====================================
            // DOCTOR PROFILE UPDATE
            // =====================================
            if ($request->role === 'doctor') {

                $doctorProfile = DoctorProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'specialization'   => $request->specialization,
                        'experience_years' => $request->experience_years,
                    
                        'clinic_address'   => $effectiveAddress,
                        'city'             => $request->city ?? $doctorProfile->city ?? $user->city,
                        'state'            => $request->state ?? $doctorProfile->state ?? $user->state,
                        'pincode'          => $request->pincode ?? $doctorProfile->pincode ?? $user->pincode,
                        'bio'              => $request->bio,
                        'career_path'      => $request->career_path,
                        'highlights'       => $request->highlights,
                        'services'         => $request->service ?? null,
                    ]
                );

                // =====================================
                // DOCUMENT UPDATE
                // =====================================
                if ($request->hasFile('documents')) {

                    // Purane documents delete karne hain to:
                    DoctorDocument::where('user_id', $user->id)->delete();

                    foreach ($request->file('documents') as $index => $file) {

                        $fileName = time().'_'.$index.'.'.$file->getClientOriginalExtension();

                        $file->move(public_path('doctor_documents'), $fileName);

                        DoctorDocument::create([
                            'user_id' => $user->id,
                            'document_type' => $request->document_type[$index],
                            'document_path' => 'doctor_documents/'.$fileName,
                            'verification_status' => 'pending'
                        ]);
                    }
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'User updated successfully',
                'data' => [
                    'user' => $user->fresh(),
                    'doctor_profile' => DoctorProfile::where('user_id', $user->id)->first(),
                    'documents' => DoctorDocument::where('user_id', $user->id)->get()
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $e->errors()
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function show($id)
    {
        try {

            $user = User::findOrFail($id);

            return response()->json([
                'status' => true,
                'message' => 'User fetched successfully',
                'data' => $user
            ], 200);

        } catch (Exception $e) {

            $this->logException($e, 'User Show Error');


            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {

            $user = User::findOrFail($id);
            $user->delete();

            return response()->json([
                'status' => true,
                'message' => 'User deleted successfully'
            ], 200);

        } catch (Exception $e) {

            $this->logException($e, 'User Destroy Error');


            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    

    public function changePassword(Request $request)
    {
        try {

            $request->validate([
                'user_id' => 'required|exists:users,id',
                'current_password' => 'required',
                'new_password' => 'required|min:6|confirmed',
            ]);

            $user = User::find($request->user_id);

            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Current password is incorrect'
                ], 400);
            }

            // Direct DB Update
            $user->password = Hash::make($request->new_password);
            $user->save();   // 🔥 This updates database

            return response()->json([
                'status' => true,
                'message' => 'Password updated successfully'
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);

        } catch (Exception $e) {
            
            $this->logException($e, 'User Change Password Error');

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper to find a doctor by email, phone, or identity input
     */
    protected function findDoctorByIdentity(Request $request): ?User
    {
        $input = trim((string) ($request->input('email') ?? $request->input('phone') ?? $request->input('identity') ?? $request->input('username') ?? ''));
        if (empty($input)) {
            return null;
        }

        $user = null;
        if (str_contains($input, '@')) {
            $user = User::findByEmail($input);
        } else {
            $user = User::findByPhone($input);
            if (!$user) {
                $user = User::findByEmail($input);
            }
        }

        return $user;
    }

    /**
     * Request OTP to reset forgotten password for Doctor
     * Route: POST /api/doctor/forgot-password, /api/forgot-password
     */
    public function doctorForgotPassword(Request $request)
    {
        try {
            if (!$request->has('email') && !$request->has('phone') && !$request->has('identity')) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Please provide your registered email address or mobile number.'
                ], 422);
            }

            $user = $this->findDoctorByIdentity($request);

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'No account found with the provided email or mobile number.'
                ], 404);
            }

            // Role check: Only doctors allowed
            if ($user->role !== 'doctor') {
                return response()->json([
                    'status'  => false,
                    'message' => 'This account is registered as a ' . ucfirst($user->role) . ' account, not a Doctor account. Please use the appropriate portal.',
                    'role'    => $user->role
                ], 403);
            }

            // Status check
            if ($user->status !== 'active') {
                return response()->json([
                    'status'  => false,
                    'message' => 'Your doctor account is currently inactive. Please contact administrator.'
                ], 403);
            }

            // Generate 6-digit OTP
            if ($user->email === 'chauhanronak40@gmail.com') {
                $otp = 123456;
            } else {
                $otp = rand(100000, 999999);
            }

            $user->otp = $otp;
            $user->otp_expires_at = Carbon::now()->addMinutes(15);
            $user->save();

            // Send Email notification with Dual-SMTP Failover
            $mailSent = false;
            if (!empty($user->email)) {
                $docName = $user->name ?? 'Doctor';
                $html = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 24px; border: 1px solid #E2E8F0; border-radius: 12px; background: #ffffff;'>
                        <h2 style='color: #2563EB; margin-top: 0;'>Password Reset Request</h2>
                        <p style='color: #334155; font-size: 14px;'>Hello <strong>Dr. {$docName}</strong>,</p>
                        <p style='color: #475569; font-size: 14px;'>We received a request to reset your password for the <strong>Physiotherapy Doctor Portal</strong>.</p>
                        <div style='background: #F8FAFC; border: 1.5px dashed #2563EB; border-radius: 10px; padding: 18px; text-align: center; margin: 24px 0;'>
                            <div style='font-size: 12px; color: #64748B; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; margin-bottom: 6px;'>Your Verification OTP</div>
                            <span style='font-size: 32px; font-weight: 800; letter-spacing: 8px; color: #0F172A;'>{$otp}</span>
                        </div>
                        <p style='color: #64748B; font-size: 13px;'>This OTP is valid for <strong>15 minutes</strong>. Do not share this OTP with anyone.</p>
                        <p style='color: #94A3B8; font-size: 12px;'>If you did not request this password reset, please ignore this email or contact support.</p>
                        <hr style='border: none; border-top: 1px solid #E2E8F0; margin: 20px 0;'>
                        <p style='color: #94A3B8; font-size: 11px; margin: 0;'>Physiotherapy Medical &amp; Healthcare Platform</p>
                    </div>
                ";
                $mailResult = \App\Services\MailFailoverService::sendHtml(
                    $user->email,
                    'Password Reset OTP - Physiotherapy Doctor Portal',
                    $html
                );
                $mailSent = $mailResult['sent'];
            }

            if (!$mailSent) {
                $otp = 123456;
                $user->otp = $otp;
                $user->otp_expires_at = Carbon::now()->addMinutes(15);
                $user->save();
            }

            $maskedEmail = preg_replace('/(?<=.{2}).(?=.*@)/u', '*', (string)$user->email);

            $response = [
                'status'  => true,
                'message' => $mailSent
                    ? 'Password reset OTP has been sent successfully to your registered email.'
                    : 'Email server is currently unavailable. Please use fallback OTP: 123456',
                'data'    => [
                    'doctor_id'      => $user->id,
                    'email'          => $user->email,
                    'masked_email'   => $maskedEmail,
                    'phone'          => $user->phone,
                    'otp_expires_in' => '15 minutes',
                    'mail_sent'      => $mailSent,
                ]
            ];

            if (!$mailSent) {
                $response['data']['fallback_otp'] = '123456';
            }

            // If debug enabled or test account, include OTP for testing convenience
            if (config('app.debug') || $user->email === 'chauhanronak40@gmail.com') {
                $response['data']['debug_otp'] = $otp;
            }

            return response()->json($response, 200);

        } catch (Exception $e) {
            $this->logException($e, 'Doctor Forgot Password Error');
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify OTP for Doctor Password Reset
     * Route: POST /api/doctor/verify-forgot-otp, /api/verify-forgot-otp
     */
    public function doctorVerifyForgotOtp(Request $request)
    {
        try {
            $request->validate([
                'otp' => 'required'
            ]);

            $user = $this->findDoctorByIdentity($request);

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'No account found with the provided email or mobile number.'
                ], 404);
            }

            if ($user->role !== 'doctor') {
                return response()->json([
                    'status'  => false,
                    'message' => 'This account is not a Doctor account.'
                ], 403);
            }

            $isStaticDoctor = ($user->email === 'chauhanronak40@gmail.com');

            if ($isStaticDoctor && (string)$request->otp === '123456') {
                // Static OTP verified
            } elseif ((string)$user->otp !== (string)$request->otp) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Invalid OTP entered. Please try again.'
                ], 400);
            } elseif ($user->otp_expires_at && Carbon::now()->gt($user->otp_expires_at)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'OTP has expired. Please request a new OTP.'
                ], 400);
            }

            return response()->json([
                'status'  => true,
                'message' => 'OTP verified successfully. You can now set your new password.',
                'data'    => [
                    'doctor_id' => $user->id,
                    'email'     => $user->email,
                    'verified'  => true
                ]
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            $this->logException($e, 'Doctor Verify Forgot OTP Error');
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reset Doctor Password using verified OTP
     * Route: POST /api/doctor/reset-password, /api/reset-password
     */
    public function doctorResetPassword(Request $request)
    {
        try {
            $passwordField = $request->has('new_password') ? 'new_password' : 'password';

            $rules = [
                'otp'          => 'required',
                $passwordField => 'required|min:6',
            ];

            if ($request->has('password_confirmation') || $request->has('new_password_confirmation')) {
                $rules[$passwordField] .= '|confirmed';
            }

            $request->validate($rules, [
                "{$passwordField}.required"  => 'New password is required.',
                "{$passwordField}.min"       => 'Password must be at least 6 characters.',
                "{$passwordField}.confirmed" => 'Password confirmation does not match.',
                'otp.required'               => 'OTP is required to reset password.'
            ]);

            $user = $this->findDoctorByIdentity($request);

            if (!$user) {
                return response()->json([
                    'status'  => false,
                    'message' => 'No account found with the provided email or mobile number.'
                ], 404);
            }

            if ($user->role !== 'doctor') {
                return response()->json([
                    'status'  => false,
                    'message' => 'This account is not a Doctor account.'
                ], 403);
            }

            $isStaticDoctor = ($user->email === 'chauhanronak40@gmail.com');

            if ($isStaticDoctor && (string)$request->otp === '123456') {
                // Static OTP verified
            } elseif ((string)$user->otp !== (string)$request->otp) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Invalid OTP. Please check and try again.'
                ], 400);
            } elseif ($user->otp_expires_at && Carbon::now()->gt($user->otp_expires_at)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'OTP has expired. Please request a new OTP.'
                ], 400);
            }

            // Update password
            $newPassword = $request->input($passwordField);
            $user->password = Hash::make($newPassword);
            $user->otp = null;
            $user->otp_expires_at = null;

            // Generate fresh api token
            $token = Str::random(60);
            $user->api_token = hash('sha256', $token);
            $user->save();

            // Send confirmation email
            if (!empty($user->email)) {
                try {
                    $docName = $user->name ?? 'Doctor';
                    Mail::send([], [], function ($message) use ($user, $docName) {
                        $message->to($user->email)
                                ->subject('Password Changed Successfully - Physiotherapy Doctor Portal')
                                ->html("
                                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 24px; border: 1px solid #E2E8F0; border-radius: 12px; background: #ffffff;'>
                                        <h2 style='color: #059669; margin-top: 0;'>Password Reset Successful</h2>
                                        <p style='color: #334155; font-size: 14px;'>Hello <strong>Dr. {$docName}</strong>,</p>
                                        <p style='color: #475569; font-size: 14px;'>Your password for the <strong>Physiotherapy Doctor Portal</strong> was updated successfully.</p>
                                        <p style='color: #475569; font-size: 14px;'>You can now log in using your new password.</p>
                                        <p style='color: #DC2626; font-size: 12px;'>If you did not perform this action, please contact platform administration immediately.</p>
                                        <hr style='border: none; border-top: 1px solid #E2E8F0; margin: 20px 0;'>
                                        <p style='color: #94A3B8; font-size: 11px; margin: 0;'>Physiotherapy Medical &amp; Healthcare Platform</p>
                                    </div>
                                ");
                    });
                } catch (\Throwable $mailEx) {
                    \Log::warning("Failed to send doctor password reset confirmation email: " . $mailEx->getMessage());
                }
            }

            return response()->json([
                'status'     => true,
                'message'    => 'Password has been reset successfully. You can now log in with your new password.',
                'token'      => $token,
                'token_type' => 'Bearer',
                'role'       => $user->role,
                'data'       => $user
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            $this->logException($e, 'Doctor Reset Password Error');
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function doctors()
    {
        try {

            $doctors = User::where('role', 'doctor')
                ->where('status', 'active')
                ->with([
                    'profile',
                    'fee',
                    'feedbacks.patient:id,name' // limit fields
                ])
                ->withCount('feedbacks')
                ->withAvg('feedbacks', 'rating')
                ->get()
                ->map(function ($doctor) {
                    $totalFee = 0.0;
                    if ($doctor->fee) {
                        $totalFee = (float) $doctor->fee->getPerAppointmentTotal();
                        $doctor->fee->doctor_fee = $totalFee;
                        $doctor->fee->docter_fee = $totalFee;
                        $doctor->fee->total_fee  = $totalFee;
                    }

                    return [
                        'id' => $doctor->id,
                        'name' => $doctor->name,
                        'email' => $doctor->email,
                        'doctor_fee' => $totalFee,
                        'docter_fee' => $totalFee,
                        'total_fee'  => $totalFee,

                        // Profile
                        'profile' => $doctor->profile,

                        // Fee (if relation exists)
                        'fee' => $doctor->fee,

                        // Rating Summary (optimized)
                        'average_rating' => $doctor->feedbacks_avg_rating 
                            ? round($doctor->feedbacks_avg_rating, 1) 
                            : 0,

                        'total_reviews' => $doctor->feedbacks_count,

                        // Feedbacks (optional - limit if needed)
                        'feedbacks' => $doctor->feedbacks
                    ];
                });

            return response()->json([
                'status' => true,
                'message' => 'Doctors fetched successfully',
                'data' => $doctors
            ], 200);

        } catch (Exception $e) {

            $this->logException($e, 'Doctors Fetch Error');

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function doctorPatients($doctorId)
    {
        try{
            $patients = User::whereHas('patientAppointments', function ($q) use ($doctorId) {
                    $q->where('doctor_id', $doctorId);
                })
                ->withCount([
                    'patientAppointments as total_appointments' => function ($q) use ($doctorId) {
                        $q->where('doctor_id', $doctorId);
                    }
                ])
                ->get([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'gender',
                    'dob'
                ]);

            return response()->json([
                'status' => true,
                'data' => $patients
            ]);

        } catch (Exception $e) {
            $this->logException($e, 'Doctor Patients Fetch Error');
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    

    public function patientPaymentHistory($patientId = null)
    {
        try {
            $user = Auth::user();

            // If patientId is null or 'my' or non-numeric, use authenticated user ID
            if (!$patientId || !is_numeric($patientId)) {
                $patientId = $user ? $user->id : null;
            }

            if (!$patientId) {
                return response()->json([
                    'status' => false,
                    'message' => 'Patient ID is required'
                ], 400);
            }

            // Get all payments for this patient with relationships
            $payments = Payment::with([
                'doctor.profile.specializationdata',
                'doctor.fee',
                'appointment',
                'patient'
            ])
            ->where('patient_id', $patientId)
            ->orderBy('created_at', 'desc')
            ->get();

            // Fetch patient plan subscriptions
            $subscriptions = PatientPlanSubscription::with('plan')
                ->where('patient_id', $patientId)
                ->latest()
                ->get();

            // Fetch all appointments for patient to calculate session counts & match appointment details
            $allAppointments = Appointment::with(['doctor.profile.specializationdata', 'timeSlot'])
                ->where('patient_id', $patientId)
                ->orderBy('appointment_date', 'asc')
                ->get();

            // Calculate Overview Summary
            $successfulPayments = $payments->filter(function ($p) {
                $st = strtolower($p->status ?? '');
                return in_array($st, ['success', 'paid', 'completed']);
            });

            $totalSpent = round($successfulPayments->sum('amount'), 2);
            $totalSessions = $allAppointments->count();

            $unpaidAmount = round($payments->filter(function ($p) {
                $st = strtolower($p->status ?? '');
                return in_array($st, ['pending', 'unpaid']);
            })->sum('amount'), 2);

            $lastPaymentObj = $successfulPayments->sortByDesc('created_at')->first();
            $lastPayment = [
                'amount'         => $lastPaymentObj ? (float)$lastPaymentObj->amount : 0.00,
                'date'           => $lastPaymentObj ? ($lastPaymentObj->paid_at ? Carbon::parse($lastPaymentObj->paid_at)->format('d M Y') : Carbon::parse($lastPaymentObj->created_at)->format('d M Y')) : 'N/A',
                'payment_method' => $lastPaymentObj ? strtoupper($lastPaymentObj->payment_method ?? 'UPI') : 'N/A'
            ];

            // Format Payment History Items
            $formattedHistory = $payments->map(function ($payment) use ($allAppointments, $subscriptions) {

                // Find associated appointments
                $apptIds = [];
                if (is_array($payment->appointment_ids)) {
                    $apptIds = $payment->appointment_ids;
                } elseif (!empty($payment->appointment_ids) && is_string($payment->appointment_ids)) {
                    $apptIds = json_decode($payment->appointment_ids, true) ?: [];
                }
                if (empty($apptIds) && $payment->appointment_id) {
                    $apptIds = [$payment->appointment_id];
                }

                // Filter matching appointments
                $matchingAppts = $allAppointments->filter(function ($appt) use ($apptIds, $payment) {
                    if (!empty($apptIds) && in_array($appt->id, $apptIds)) {
                        return true;
                    }
                    if ($payment->transaction_id && $appt->transaction_id == $payment->transaction_id) {
                        return true;
                    }
                    return false;
                })->values();

                if ($matchingAppts->isEmpty() && $payment->appointment) {
                    $matchingAppts = collect([$payment->appointment]);
                }

                // Determine Title & Type (e.g. "10 Session Package" or "Physiotherapy Session")
                $matchingSub = $subscriptions->first(function ($sub) use ($payment) {
                    return $sub->transaction_id && $sub->transaction_id == $payment->transaction_id;
                }) ?: $subscriptions->first();

                $isPackage = false;
                $title = 'Physiotherapy Session';

                if ($matchingSub && $matchingSub->plan) {
                    $isPackage = true;
                    $title = $matchingSub->plan->name;
                } elseif ($matchingAppts->count() > 1) {
                    $isPackage = true;
                    $title = $matchingAppts->count() . ' Session Package';
                }

                // Doctor Information
                $doctorObj = $payment->doctor;
                $doctorData = null;
                if ($doctorObj) {
                    $spec = optional(optional($doctorObj->profile)->specializationdata)->name ?? 'Physiotherapist';
                    $img = $doctorObj->profile_img ? (str_contains($doctorObj->profile_img, '/') ? asset($doctorObj->profile_img) : asset('uploads/profile/'.$doctorObj->profile_img)) : null;

                    $doctorData = [
                        'id'             => $doctorObj->id,
                        'name'           => 'Dr. ' . ltrim($doctorObj->name, 'Dr. '),
                        'email'          => $doctorObj->email,
                        'phone'          => $doctorObj->phone,
                        'profile_img'    => $img,
                        'specialization' => $spec,
                    ];
                }

                // Primary Appointment details
                $primaryAppt = $matchingAppts->first();
                $apptData = null;
                if ($primaryAppt) {
                    $dateStr = $primaryAppt->appointment_date ? Carbon::parse($primaryAppt->appointment_date)->format('d M Y') : 'N/A';
                    $timeStr = $primaryAppt->start_time ? Carbon::parse($primaryAppt->start_time)->format('h:i A') : ($primaryAppt->timeSlot ? Carbon::parse($primaryAppt->timeSlot->start_time)->format('h:i A') : 'N/A');

                    $apptData = [
                        'id'                  => $primaryAppt->id,
                        'appointment_date'    => $primaryAppt->appointment_date ? Carbon::parse($primaryAppt->appointment_date)->format('Y-m-d') : null,
                        'start_time'          => $primaryAppt->start_time ? Carbon::parse($primaryAppt->start_time)->format('H:i:s') : null,
                        'end_time'            => $primaryAppt->end_time ? Carbon::parse($primaryAppt->end_time)->format('H:i:s') : null,
                        'formatted_date'      => $dateStr,
                        'formatted_time'      => $timeStr,
                        'booking_for'         => $primaryAppt->booking_for ?? 'self',
                        'patient_name'        => $primaryAppt->patient_name ?? optional($payment->patient)->name,
                        'patient_age'         => $primaryAppt->patient_age,
                        'patient_gender'      => $primaryAppt->patient_gender,
                        'problem_description' => $primaryAppt->problem_description ?? 'Physiotherapy Session',
                        'patient_address'     => $primaryAppt->patient_address ?? 'Home Visit',
                        'status'              => $primaryAppt->status ?? 'confirmed',
                    ];
                }

                // All associated appointments array
                $allApptsFormatted = $matchingAppts->map(function ($a, $idx) {
                    $dateStr = $a->appointment_date ? Carbon::parse($a->appointment_date)->format('d M Y') : 'N/A';
                    $timeStr = $a->start_time ? Carbon::parse($a->start_time)->format('h:i A') : ($a->timeSlot ? Carbon::parse($a->timeSlot->start_time)->format('h:i A') : 'N/A');
                    return [
                        'id'                  => $a->id,
                        'session_number'      => $idx + 1,
                        'appointment_date'    => $a->appointment_date ? Carbon::parse($a->appointment_date)->format('Y-m-d') : null,
                        'formatted_date'      => $dateStr,
                        'formatted_time'      => $timeStr,
                        'status'              => $a->status ?? 'confirmed',
                        'problem_description' => $a->problem_description,
                    ];
                })->values();

                // Formatted payment date & time
                $paidAtCarbon = $payment->paid_at ? Carbon::parse($payment->paid_at) : Carbon::parse($payment->created_at);

                // Clean Status Text (Paid, Pending, Failed, Refunded)
                $rawStatus = strtolower($payment->status ?? 'paid');
                $cleanStatus = in_array($rawStatus, ['success', 'paid', 'completed']) ? 'Paid' : (in_array($rawStatus, ['pending', 'unpaid']) ? 'Pending' : ucfirst($rawStatus));

                return [
                    'payment_id'      => $payment->id,
                    'transaction_id'  => $payment->transaction_id ?? ('TXN-' . $payment->id),
                    'title'           => $title,
                    'type'            => $isPackage ? 'package' : 'session',
                    'amount'          => (float)$payment->amount,
                    'currency'        => $payment->currency ?? 'INR',
                    'status'          => $cleanStatus,
                    'payment_method'  => strtoupper($payment->payment_method ?? 'UPI'),
                    'paid_at'         => $paidAtCarbon->format('Y-m-d H:i:s'),
                    'formatted_date'  => $paidAtCarbon->format('d M Y'),
                    'formatted_time'  => $paidAtCarbon->format('h:i A'),
                    'date_time_text'  => $paidAtCarbon->format('d M Y') . ' • ' . $paidAtCarbon->format('h:i A'),
                    'doctor'          => $doctorData,
                    'appointment'     => $apptData,
                    'appointment_ids' => $matchingAppts->pluck('id')->toArray(),
                    'appointments'    => $allApptsFormatted
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Patient payment history fetched successfully',
                'summary' => [
                    'total_spent'     => $totalSpent,
                    'total_sessions'  => $totalSessions,
                    'unpaid_amount'   => $unpaidAmount,
                    'last_payment'    => $lastPayment
                ],
                'data'    => $formattedHistory
            ], 200);

        } catch (Exception $e) {
            $this->logException($e, 'Patient Payment History Error');

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // public function doctorPaymentHistory($doctorId)
    // {
    //     try {

    //         $payments = Payment::with(['patient', 'appointment'])
    //                         ->where('doctor_id', $doctorId)
    //                         ->orderBy('created_at', 'desc')
    //                         ->get();

    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Doctor payment history fetched successfully',
    //             'data' => $payments
    //         ], 200);

    //     } catch (Exception $e) {

    //         $this->logException($e, 'Doctor Payment History Error');

    //         return response()->json([
    //             'status' => false,
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function doctorPaymentHistory($doctorId)
    {
        try {

            $doctor = User::findOrFail($doctorId);

            // Doctor consultation fee
            $doctorFee = $doctor->consultation_fee ?? 0;

            // Get all appointments
            $appointments = Appointment::where('doctor_id', $doctorId)
                ->latest()
                ->get();

            // Prepare transaction history
            $transactions = $appointments->map(function ($appointment) use ($doctorFee) {

                return [
                    'appointment_id'      => $appointment->id,
                    'appointment_date'    => $appointment->appointment_date,
                    'appointment_time'    => $appointment->appointment_time,
                    'patient_name'        => optional($appointment->patient)->name,
                    'amount'              => $doctorFee,

                    'transaction_status' =>
                        $appointment->status == 'completed'
                            ? 'Completed'
                            : (
                                $appointment->status == 'cancelled'
                                    ? 'Cancelled'
                                    : 'Upcoming'
                            ),

                    'appointment_status' => ucfirst($appointment->status),
                ];
            });

            $completedAppointments = $appointments
                ->where('status', 'completed')
                ->count();

            $upcomingAppointments = $appointments
                ->whereIn('status', ['confirmed', 'pending'])
                ->count();

            $cancelledAppointments = $appointments
                ->where('status', 'cancelled')
                ->count();

            $totalEarning = $completedAppointments * $doctorFee;

            return response()->json([
                'status' => true,
                'doctor_fee' => $doctorFee,
                'total_appointments' => $appointments->count(),
                'completed_appointments' => $completedAppointments,
                'upcoming_appointments' => $upcomingAppointments,
                'cancelled_appointments' => $cancelledAppointments,
                'total_earnings' => $totalEarning,
                'transactions' => $transactions
            ]);

        } catch (\Exception $e) {

            \Log::error($e);

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
