<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http; // ⬅️ untuk kirim request HTTP API
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller
{
    // 📱 Form input nomor HP
    public function index()
    {
        return view('auth.forgot');
    }

    // 🚀 Kirim kode OTP via WhatsApp
    public function sendResetCode(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|exists:users,phone',
        ]);

        $user = User::where('phone', $request->phone)->first();

        // Buat kode OTP 6 digit
        $code = rand(100000, 999999);
        $user->update(['reset_code' => $code]);

        // Kirim pesan ke WhatsApp via Fonnte API
        try {
            $response = Http::withHeaders([
                'Authorization' => env('FONNTE_TOKEN'), // token disimpan di .env
            ])->post('https://api.fonnte.com/send', [
                'target' => $user->phone,
                'message' => "Kode OTP untuk reset password Anda adalah: *{$code}*\nJangan bagikan kode ini ke siapa pun.",
            ]);

            if ($response->successful()) {
                Log::info("OTP terkirim ke {$user->phone}: {$code}");
            } else {
                Log::error("Gagal kirim OTP ke {$user->phone}. Response: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("Error kirim OTP: " . $e->getMessage());
        }

        // Redirect ke halaman input kode reset
        return redirect()
            ->route('password.resetForm')
            ->with('success', 'Kode OTP telah dikirim ke WhatsApp Anda!');
    }

    // 🔐 Form input kode OTP + password baru
    public function showResetForm()
    {
        return view('auth.reset');
    }

    // 🔄 Proses reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|exists:users,phone',
            'reset_code' => 'required|numeric',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::where('phone', $request->phone)
                    ->where('reset_code', $request->reset_code)
                    ->first();

        if (!$user) {
            return back()->withErrors([
                'reset_code' => 'Kode OTP salah atau nomor tidak cocok.',
            ]);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
            'reset_code' => null,
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil direset! Silakan login kembali.');
    }
}
