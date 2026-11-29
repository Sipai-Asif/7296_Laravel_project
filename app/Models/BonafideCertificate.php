<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonafideCertificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_no', 'student_name', 'father_name', 'enrollment_no',
        'course', 'class_year', 'academic_year', 'dob', 'gender',
        'purpose', 'issue_date', 'conduct', 'remarks',
    ];

    protected $casts = [
        'dob' => 'date',
        'issue_date' => 'date',
    ];

    protected static function booted(): void
    {
        // Auto-generate certificate number like BON-2026-0001
        static::creating(function (self $certificate) {
            if (empty($certificate->certificate_no)) {
                $year = now()->year;
                $next = (static::whereYear('created_at', $year)->count()) + 1;
                do {
                    $no = sprintf('BON-%d-%04d', $year, $next++);
                } while (static::where('certificate_no', $no)->exists());
                $certificate->certificate_no = $no;
            }
        });
    }
}
