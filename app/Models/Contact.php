<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'handled_at' => 'datetime',
    ];

    public const STATUSES = [
        'new' => 'Mới',
        'processing' => 'Đang xử lý',
        'done' => 'Đã xử lý',
    ];

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }
}
