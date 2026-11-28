<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function applicant(): HasOne
    {
        return $this->hasOne(Applicant::class);
    }

    public function reviewedApplicants(): HasMany
    {
        return $this->hasMany(
            Applicant::class,
            'account_reviewed_by'
        );
    }

    public function createdScholarships(): HasMany
    {
        return $this->hasMany(
            Scholarship::class,
            'created_by'
        );
    }

    public function reviewedApplications(): HasMany
    {
        return $this->hasMany(
            ScholarshipApplication::class,
            'reviewed_by'
        );
    }

    public function reviewedPayments(): HasMany
    {
        return $this->hasMany(
            Payment::class,
            'reviewed_by'
        );
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }
}
