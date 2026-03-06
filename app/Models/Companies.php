<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Companies extends Model
{
    protected $fillable = [
        'name',
        'email',
        'website',
        'logo'
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'company_id');
    }
}
