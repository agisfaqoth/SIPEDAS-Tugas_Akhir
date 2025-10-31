<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class AuthController extends Controller
{
    // Halaman utama login/auth
    public function index()
    {
        return view('login'); // Pastikan ada view 'login.php' di folder 'Views'
    }

    // Proses pengiriman OTP
    public function sendOtp()
    {
        $phone_number = $this->request->getPost('phone_number');

        // Validasi nomor HP (harus angka 10-15 digit)
        if (!preg_match('/^[0-9]{10,15}$/', $phone_number)) {
            session()->setFlashdata('error', 'Nomor HP tidak valid!');
            return redirect()->back();
        }

        // Generate OTP 6 digit
        $otp = rand(100000, 999999);

        // Simpan OTP dan nomor HP di session sementara (misalnya 5 menit)
        session()->setTempdata('otp', $otp, 300);
        session()->setTempdata('phone_number', $phone_number, 300);

        // Simulasi pengiriman OTP (log message) - Gantilah dengan API SMS seperti Twilio
        log_message('info', 'OTP untuk nomor ' . $phone_number . ' adalah: ' . $otp);

        // Redirect ke halaman OTP terkirim
        return redirect()->to('/otp-sent');
    }

    // Halaman OTP terkirim
    public function otpSent()
    {
        // Pastikan session OTP tersedia sebelum menampilkan halaman
        if (!session()->getTempdata('otp')) {
            return redirect()->to('/login')->with('error', 'Silakan kirim OTP terlebih dahulu.');
        }

        return view('otp_sent'); // Pastikan ada view 'otp_sent.php' di folder 'Views'
    }
}
