<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Admin;
use App\Models\Faculty;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $admins = User::where('role', 'admin')->count();
        $faculty = User::where('role', 'faculty')->count();
        $students = User::where('role', 'student')->count();

        $usersPerMonth = User::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact('totalUsers', 'admins', 'faculty', 'students', 'usersPerMonth'));
    }

    public function index()
    {
        $users = User::with(['admin', 'faculty', 'student'])->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,faculty,student',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:admins,email|unique:faculty,email|unique:students,email',
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => true,
        ]);

        if ($request->role === 'admin') {
            Admin::create([
                'user_id' => $user->id,
                'employee_id' => 'ADM-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'department' => $request->department,
                'email' => $request->email,
                'contact' => $request->contact,
            ]);
        } elseif ($request->role === 'faculty') {
            Faculty::create([
                'user_id' => $user->id,
                'faculty_id' => 'FAC-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'department' => $request->department,
                'email' => $request->email,
                'contact' => $request->contact,
            ]);
        } else {
            Student::create([
                'user_id' => $user->id,
                'student_id' => 'STU-' . str_pad($user->id, 3, '0', STR_PAD_LEFT),
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'department' => $request->department,
                'email' => $request->email,
                'contact' => $request->contact,
            ]);
        }

        return redirect('/admin/users')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate(['status' => 'required|boolean']);
        $user->update(['status' => $request->status]);
        return back()->with('success', 'User status updated.');
    }

    public function archive($id)
    {
        $user = User::findOrFail($id);
        $user->update(['archive' => true]);
        return back()->with('success', 'User archived.');
    }

    public function reports()
    {
        $data = [
            'totalUsers' => User::count(),
            'activeUsers' => User::where('status', true)->count(),
            'archivedUsers' => User::where('archive', true)->count(),
        ];
        return view('admin.reports', compact('data'));
    }
}
