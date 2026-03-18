<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'username', 'password', 'role', 'status', 'archive',
    ];

    protected $hidden = ['password'];

    public function admin() { return $this->hasOne(Admin::class); }
    public function faculty() { return $this->hasOne(Faculty::class); }
    public function student() { return $this->hasOne(Student::class); }
}
