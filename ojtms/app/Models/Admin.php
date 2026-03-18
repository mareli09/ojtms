<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'employee_id', 'first_name', 'middle_name', 'last_name',
        'department', 'email', 'contact',
    ];

    public function user() { return $this->belongsTo(User::class); }
}
