<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class BusinessCredential extends Model
{
    protected $fillable = [
        'business_id',
        'hosting_email', 'hosting_password',
        'db_name', 'db_username', 'db_password',
        'website_url', 'login_url', 'website_email', 'website_password',
    ];

    private array $encryptedFields = [
        'hosting_password', 'db_password', 'website_password',
    ];

    public function setAttribute($key, $value): mixed
    {
        if (in_array($key, $this->encryptedFields) && !empty($value)) {
            $value = Crypt::encryptString($value);
        }
        return parent::setAttribute($key, $value);
    }

    public function getAttribute($key): mixed
    {
        $value = parent::getAttribute($key);
        if (in_array($key, $this->encryptedFields) && !empty($value)) {
            try {
                return Crypt::decryptString($value);
            } catch (\Exception) {
                return $value;
            }
        }
        return $value;
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
