<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $casts = [
        'logged_in_at' => 'datetime',
    ];

    protected $fillable = [
        'user_id',
        'email',
        'ip_address',
        'user_agent',
        'logged_in_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
