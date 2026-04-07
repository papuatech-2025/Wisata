<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use App\Mail\MailSend;

class RegisterController extends Controller
{
    /**
     * Tampilkan halaman register
     */
    public function register()
    {
        return view('Register.register');
    }

    /**
     * Proses register user baru
     */
    public function actionregister(Request $request)
    {
        // Generate random verify key
        $verifyKey = Str::random(100);

        // Simpan user baru ke database
        $user = User::create([
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password), // hash password
            'role' => $request->role,
            'verify_key' => $verifyKey,
            //'active' => 0 // set default inactive
        ]);

        // Siapkan data email verifikasi
        $details = [
            'username' => $request->username,
            'role' => $request->role,
            'website' => 'www.ayongoding.com',
            'datetime' => now()->format('Y-m-d H:i:s'),
            'url' => request()->getHttpHost() . '/register/verify/' . $verifyKey
        ];

        // Kirim email verifikasi
        Mail::to($request->email)->send(new MailSend($details));

        // Flash pesan sukses
        Session::flash('message', 'Link verifikasi telah dikirim ke Email Anda. Silahkan cek email Anda untuk mengaktifkan akun.');

        return redirect()->route('register');
    }

    /**
     * Verifikasi email user
     */
    public function verify($verifyKey)
    {
        $user = User::where('verify_key', $verifyKey)->first();

        if ($user) {
            $user->update(['active' => 1]);
            return "Verifikasi Berhasil. Akun Anda sudah aktif.";
        }

        return "Key tidak valid!";
    }
}