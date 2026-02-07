<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name'];

     public function document()
    {
        return $this->hasMany(Document::class);

    }

    public function user()
    {
        return $this->hasMany(User::class);

    }
}
