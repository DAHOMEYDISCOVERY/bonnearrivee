<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = ['email', 'locale', 'token', 'confirmed_at', 'unsubscribed_at', 'source'];

    protected $casts = [
        'confirmed_at' => 'datetime',
        'unsubscribed_at' => 'datetime',
    ];

    public function estActif(): bool
    {
        return $this->confirmed_at !== null && $this->unsubscribed_at === null;
    }
}
