<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientApiKey extends Model
{
    protected $fillable = [
        'client_id',
        'platform',
        'api_key',
        'access_token',
        'token_expires_at'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
