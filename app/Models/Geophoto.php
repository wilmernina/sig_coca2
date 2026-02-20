<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Geophoto extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'filename',
        'path',
        'latitude',
        'longitude',
        'altitude',
        'taken_at',
        'description',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'taken_at' => 'datetime',
    ];

    /**
     * Get the user that owns the geophoto.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}