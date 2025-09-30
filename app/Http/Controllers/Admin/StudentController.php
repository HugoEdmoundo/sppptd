<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('user')->latest()->get();
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis',
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'kelas' => 'required|string|max:50',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'nullable|string'
        ]);

        // Create user account
        $user = User::create([
            'name' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'murid'
        ]);

        // Create student profile
        Student::create([
            'user_id' => $user->id,
            'nis' => $request->nis,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Murid berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'kelas' => 'required|string|max:50',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'nullable|string',
            'status' => 'required|in:active,inactive'
        ]);

        // Update user
        $student->user->update([
            'name' => $request->nama_lengkap,
            'email' => $request->email
        ]);

        // Update student
        $student->update($request->all());

        return redirect()->route('admin.students.index')
            ->with('success', 'Data murid berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        // Delete user (akan delete student juga karena cascade)
        $student->user->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Murid berhasil dihapus.');
    }
}