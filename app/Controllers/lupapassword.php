<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\I18n\Time;

class LupaPassword extends Controller
{
    public function index()
    {
        return view('lupa_password');
    }

    public function sendOtp()
    {
        $userModel = new UserModel();
        $phoneNumber = $this->request->getPost('phone_number');

        // Cek apakah nomor HP terdaftar
        $user = $userModel->where('phone_number', $phoneNumber)->first();

        if (!$user) {
            return redirect()->to('/lupa-password')->with('error', 'Nomor HP tidak ditemukan!');
        }

        // Generate OTP 6 digit
        $otp = random_int(100000, 999999);
        $otpExpiry = Time::now()->addMinutes(5); // OTP berlaku 5 menit

        // Simpan OTP ke database
        $userModel->update($user['user_id'], [
            'otp_code' => $otp,
            'otp_expiry' => $otpExpiry
        ]);

        // Simulasi kirim OTP ke HP (Nantinya bisa pakai API SMS Gateway)
        session()->setFlashdata('success', "OTP telah dikirim ke nomor $phoneNumber (Contoh OTP: $otp)");

        return redirect()->to('/verifikasi-otp');
    }

    public function verifikasiOtp()
    {
        return view('verifikasi_otp');
    }

    public function prosesVerifikasiOtp()
    {
        $userModel = new UserModel();
        $phoneNumber = $this->request->getPost('phone_number');
        $otpInput = $this->request->getPost('otp_code');

        // Cek OTP
        $user = $userModel->where('phone_number', $phoneNumber)->first();

        if (!$user || $user['otp_code'] !== $otpInput) {
            return redirect()->to('/verifikasi-otp')->with('error', 'Kode OTP salah atau sudah kedaluwarsa!');
        }

        // Redirect ke form reset password
        return redirect()->to('/reset-password')->with('phone_number', $phoneNumber);
    }

    public function resetPassword()
    {
        return view('reset_password');
    }

    public function updatePassword()
    {
        $userModel = new UserModel();
        $phoneNumber = session()->get('phone_number');
        $newPassword = $this->request->getPost('new_password');

        // Update password
        $userModel->where('phone_number', $phoneNumber)->set('password', $newPassword)->update();

        return redirect()->to('/login')->with('success', 'Password berhasil diperbarui! Silakan login.');
    }
}
