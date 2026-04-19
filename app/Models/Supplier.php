<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CltLayup;

class Supplier extends Model
{
    protected $fillable = ['name'];

    public function layups()
    {
        return $this->hasMany(CltLayup::class);
    }
}