<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    protected $table = 'doctor_profiles';

    protected $fillable = [
        'user_id',
        'specialization',
        'service',
        'badge',
        'experience_years',
        'consultation_fee',
        'clinic_address',
        'bio',
        'career_path',
        'highlights',
        'qualification',

        'clinic_name',
        'experience_level',
        'city',
        'state',
        'pincode',
        'latitude',
        'longitude',
        'home_visit_available',
        'clinic_visit_available',
        'rating',
        'total_reviews',
        'approval_status',
    ];

    protected $casts = [
        'experience_years' => 'integer',
        'consultation_fee' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Set default consultation_fee to 800.00 if missing
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if (!isset($model->consultation_fee) || (float)$model->consultation_fee <= 0) {
                $model->consultation_fee = 800.00;
            }
        });
    }

    /**
     * Relationship: DoctorProfile belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function specializationdata ()
    {
        return $this->belongsTo(Specializations::class, 'specialization', 'id');
    }

    public function getSpecializationNamesAttribute(): array
    {
        $raw = trim((string) ($this->specialization ?? ''));
        if ($raw === '') {
            return [];
        }
        $parts = array_values(array_filter(array_map('trim', explode(',', $raw)), 'strlen'));
        $numericIds = array_values(array_filter($parts, 'is_numeric'));
        if (empty($numericIds)) {
            return $parts;
        }
        $map = Specializations::whereIn('id', $numericIds)->pluck('name', 'id');
        $names = [];
        foreach ($numericIds as $id) {
            if (isset($map[(int) $id])) {
                $names[] = $map[(int) $id];
            } elseif (isset($map[$id])) {
                $names[] = $map[$id];
            }
        }
        return $names;
    }
}