<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceUsage extends Model
{
    protected $fillable = ['user_id', 'resource_id', 'used_at'];

    protected $casts = ['used_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
}
