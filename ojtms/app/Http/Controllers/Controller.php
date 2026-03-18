<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function getCurrentStudent()
    {
        $user = session('user');
        return \App\Models\Student::where('user_id', $user['id'] ?? $user->getKey())->first();
    }

    public function getCurrentFaculty()
    {
        $user = session('user');
        return \App\Models\Faculty::where('user_id', $user['id'] ?? $user->getKey())->first();
    }
}
