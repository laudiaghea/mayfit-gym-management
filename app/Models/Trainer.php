<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    protected $guarded = ['id'];

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }
}
