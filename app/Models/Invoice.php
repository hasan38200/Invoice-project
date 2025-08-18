<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'items',
        'image'
    ];

    protected $casts = [
        'items' => 'array',
    ];

   
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}