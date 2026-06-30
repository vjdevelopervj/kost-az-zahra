<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Wajib ditambahkan untuk hashing

class AdminAuthController extends Controller
{
    public function adminloginpage()
    {
        return view('pages.admin.admin-login-page');
    }

    public function adminauth(Request $request)
    {
        $admin = Admin::where('username', $request->username)->first();

        // 1. Cek apakah username terdaftar
        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Username tidak ditemukan'
            ]);
        }

        try {
            // 2. Cek password menggunakan strict Hash Bcrypt
            if (!Hash::check($request->password, $admin->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password salah'
                ]);
            }
        } catch (\Exception $e) {
            // 3. Jika format di database bukan hash (plain text), tangkap errornya
            return response()->json([
                'success' => false,
                'message' => 'Password salah (Format keamanan tidak valid)'
            ]);
        }

        // 4. Set Session jika login sukses
        session([
            'admin_id' => $admin->id_admin,
            'admin_name' => $admin->nama_admin,
            'admin_username' => $admin->username,
        ]);

        // 5. Kirim respon sukses beserta URL tujuan redirect
        return response()->json([
            'success' => true,
            'redirect' => route('admin.dashboard')
        ]);
    }

    public function showdashboard()
    {
        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        session()->flush();

        return redirect()->route('main');
    }
}