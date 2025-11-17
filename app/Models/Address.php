<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id', 'line1', 'line2', 'city', 'state'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
