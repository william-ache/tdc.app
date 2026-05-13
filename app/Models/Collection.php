<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $guarded = [];

    public function promotora()
    {
        return $this->belongsTo(User::class, 'promotora_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
