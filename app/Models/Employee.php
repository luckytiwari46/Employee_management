<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'dob',
        'email',
        'password',
        'profile_pic',
        'is_admin',
    ];

    // One employee can have many qualifications
    public function qualifications()
    {
        return $this->hasMany(Qualification::class);
    }

    // One employee can have many experiences
    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    // One employee can have multiple addresses (current, permanent, etc.)
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }
}
