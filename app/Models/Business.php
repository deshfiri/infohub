<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Business extends Model
{
    protected $fillable = [
        'client_name', 'country', 'whatsapp_number', 'dfid_number', 'serial',
        'business_name', 'business_website',
        'payment', 'category', 'note', 'joining_date',
    ];

    protected $casts = [
        'joining_date' => 'date',
    ];

    public function credential(): HasOne
    {
        return $this->hasOne(BusinessCredential::class);
    }

    public function hasCredentials(): bool
    {
        return $this->credential()->exists();
    }
}
