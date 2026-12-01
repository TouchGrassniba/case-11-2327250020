<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'user_id',
        'seminar_id',
        'registration_code',
        'amount_due',
    ];

    protected $casts = [
        'amount_due' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seminar()
    {
        return $this->belongsTo(Seminar::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}