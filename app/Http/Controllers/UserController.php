<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->role, fn($q, $role) => $q->where('role', $role))->get();
        return view('users.user', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,operator',
        ]);

        $passwordPlain = substr($validated['email'], 0, 4) . rand(100, 999);
        User::create($validated + [
            'password' => Hash::make($passwordPlain),
            'original_password' => $passwordPlain,
            'password_edited' => false,
        ]);

        return back()->with([
            'success' => 'User berhasil ditambahkan!',
            'generated_password' => $passwordPlain,
            'generated_name' => $validated['name'],
            'generated_email' => $validated['email'],
            'generated_role' => $validated['role'],
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,operator',
            'new_password' => 'nullable|min:4'
        ]);

        if ($request->filled('new_password')) {
            $data['password'] = Hash::make($data['new_password']);
            $data['password_edited'] = true;
        }
        unset($data['new_password']);
        $user->update($data);
        return back()->with('success', 'User berhasil diupdate');
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        if (!$user->original_password) {
            return back()->with('error', 'Password original tidak ditemukan untuk user ini.');
        }

        $user->update([
            'password' => Hash::make($user->original_password),
            'password_edited' => false,
        ]);

        return back()->with('success', 'Password user "' . $user->name . '" berhasil direset ke password awal.');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return back()->with('success', 'User berhasil dihapus');
    }

    public function export()
    {
        $users = User::all();
        $filename = "Data-User-Inventaris" . date('Y-m-d') . ".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        echo "<table border='1'>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Password</th>
                </tr>";
        foreach ($users as $i => $u) {
            $passwordDisplay = $u->password_edited ? 'This password already edited by admin' : ($u->original_password ?? '-');
            echo "<tr>
                    <td>" . ($i + 1) . "</td>
                    <td>{$u->name}</td>
                    <td>{$u->email}</td>
                    <td>{$u->role}</td>
                    <td>{$passwordDisplay}</td>
                  </tr>";
        }
        
        echo "</table>";
        exit;
    }
}
