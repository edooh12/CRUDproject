<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'notes',
        'start',
        'end',
        'customer_name',
        'customer_email',
        'customer_phone',
        'status',
    ];

    protected $casts = [
        'start' => 'datetime',
        'end'   => 'datetime',
    ];

    // Remove this entirely:
    // public function user() { return $this->belongsTo(User::class); }
}