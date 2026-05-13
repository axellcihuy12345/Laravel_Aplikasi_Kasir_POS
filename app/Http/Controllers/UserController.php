<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // untuk menampilkan semua user
    public function index(Request $request)
    {
        // mengambil nilai kata kunci pencarian dari input
        $search = $request->input('search');
        // kalau $search tidak kosong, maka jalankan pencarian
        $users = User::when($search, function ($query, $search) {
            // cari user berdasarkan nama yang mirip kata kunci
            return $query->where('name', 'like', "%{$search}%")
                        // atau cari berdasarkan email
                         ->orWhere('email', 'like', "%{$search}%");
        // ambil semua hasil pencarian dari database
        })->get();
        
        // kirim data $users dan $search ke tampilan admin/users/index.blade.php
        return view('admin.users.index', compact('users', 'search'));
    }

    // mengarahkan ke halaman create
    public function create()
    {
        return view('admin.users.create');
    }

    // menyimpan data user
    public function store(Request $request)
    {
        // validasi data input agar sesuai aturan
        $request->validate([
            'name' => 'required|string|max:100',
            // unique:users = email tidak boleh sama di tabel users
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|string'
        ]);
        // simpan data ke tabel users
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            // enkripsi password sebelum disimpan (aman)
            'password' => bcrypt($request->password),
            'role' => $request->role
        ]);
        // setelah berhasil, kembali ke halaman list user
        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    // untuk masuk ke halaman edit
    public function edit(User $user)
    {
        // compact('user'), kirim data user ke view edit.blade.php
        return view('admin.users.edit', compact('user'));
    }

    // UPDATE DATA
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            // email boleh sama asal itu email milik user itu sendiri
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|string'
        ]);
        // ambil hanya 3 kolom itu
        $data = $request->only(['name', 'email', 'role']);

        // kalau password diisi, maka update juga password-nya
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }
        // update data ke database
        $user->update($data);
        // kembali ke halaman list user
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    // HAPUS DATA
    public function destroy(User $user)
    {
        // hapus data user berdasarkan ID
        $user->delete();
        // Setelah dihapus, kembalikan ke halaman daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}


