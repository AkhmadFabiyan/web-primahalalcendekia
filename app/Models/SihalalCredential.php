<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SihalalCredential extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected $casts = [
        'email_encrypted' => 'encrypted',
        'password_encrypted' => 'encrypted',
        'last_used_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
