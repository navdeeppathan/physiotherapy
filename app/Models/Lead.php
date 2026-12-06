<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_code',
        'patient_name',
        'phone',
        'alt_phone',
        'age_gender',
        'address',
        'pincode',
        'city',
        'state',
        'hospital_name',
        'referred_doctor_name',
        'condition_symptom',
        'service_required',
        'urgency',
        'source',
        'sales_user_id',
        'assigned_to',
        'status',
        'next_followup_at',
        'latest_remark',
        'appointment_id',
        'converted_at',
    ];

    protected $casts = [
        'next_followup_at' => 'datetime',
        'converted_at'     => 'datetime',
    ];

    public const STATUSES = [
        'new'            => 'New',
        'contacted'      => 'Contacted',
        'follow_up'      => 'Follow-up',
        'interested'     => 'Interested',
        'converted'      => 'Converted',
        'not_interested' => 'Not Interested',
        'lost'           => 'Lost',
    ];

    public function salesUser()
    {
        return $this->belongsTo(User::class, 'sales_user_id');
    }

    public function assignedTelecaller()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }

    public function followups()
    {
        return $this->hasMany(LeadFollowup::class)->latest('id');
    }
}
