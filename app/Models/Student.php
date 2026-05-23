<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    public function major(): BelongsTo
    {
        // Pastikan menggunakan huruf kecil 'b' pada belongsTo
        return $this->belongsTo(Major::class, 'major_id');
    }
    protected $fillable = [
        'name',
        'student_id_number',
        'email',
        'phone_number',
        'birth_date',
        'gender',
        'status',
        'major_id',
    ];
}