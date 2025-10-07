<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Company;


class Employee extends Model
{
    
protected $fillable = [
        'user_id', 'company_id', 'name', 'email', 'mobile_number', 'landline_number',
        'address', 'country_id', 'state_id', 'location', 'profile_picture',
        'employee_code', 'designation_id', 'department_id', 'doj', 'status'
    ];

    // Employee belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Employee belongs to a Company
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
