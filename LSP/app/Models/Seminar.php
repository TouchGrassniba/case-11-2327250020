<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
    public const KATEGORI = ['Teknologi', 'Bisnis', 'Kesehatan'];

    protected $fillable = [
        'title',
        'kategori',
        'description',
        'speaker',
        'event_date',
        'registration_deadline',
        'location',
        'price',
        'quota',
        'poster',
        'video_url',
        'status',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'registration_deadline' => 'datetime',
        'price' => 'decimal:2',
        'quota' => 'integer',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}