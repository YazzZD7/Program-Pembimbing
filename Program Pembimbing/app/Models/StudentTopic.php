<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTopic extends Model
{
    protected $fillable = [
        'student_id',
        'topik',
        'nama_perusahaan',
        'nama_pembimbing_lapangan',
        'alamat_perusahaan',
        'lama_kp',
        'is_cancelled',
        'cancelled_by',
        'cancelled_at',
    ];

    protected $casts = [
        'is_cancelled' => 'boolean',
        'cancelled_at' => 'datetime',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    // Helper Methods
    public function isActive()
    {
        return !$this->is_cancelled;
    }
}
