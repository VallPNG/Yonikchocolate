<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const MAX_PERCOBAAN_GAGAL = 5;
    private const DURASI_KUNCI_MENIT = 15;

    /**
     * Menampilkan halaman registrasi pelanggan baru.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->peran === 'pelanggan') {
            return redirect()->route('beranda');
        }

        return view('pelanggan.auth.register');
    }

    /**
     * Memproses pendaftaran akun pelanggan baru (3.4.1.3 & KP-11).
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'nama_lengkap' => ['required', 'string', 'min:3', 'max:100'],
                'email' => ['required', 'email', 'max:100', 'unique:pengguna,email'],
                'no_telepon' => ['required', 'string', 'max:20'],
                'alamat' => ['required', 'string', 'min:10', 'max:255'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'terms' => ['accepted'],
            ],
            [
                'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
                'nama_lengkap.min' => 'Nama lengkap minimal 3 karakter.',
                'nama_lengkap.max' => 'Nama lengkap maksimal 100 karakter.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.max' => 'Alamat email maksimal 100 karakter.',
                'email.unique' => 'Alamat email sudah terdaftar. Silakan masuk atau gunakan email lain.',
                'no_telepon.required' => 'Nomor WhatsApp / telepon wajib diisi.',
                'alamat.required' => 'Alamat pengiriman utama wajib diisi.',
                'alamat.min' => 'Alamat pengiriman minimal 10 karakter agar kurir mudah menemukan lokasi.',
                'alamat.max' => 'Alamat pengiriman maksimal 255 karakter.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
                'terms.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan serta Kebijakan Privasi.',
            ]
        );

        $normalizedPhone = $this->normalizePhoneNumber($validated['no_telepon']);

        if (! preg_match('/^08\d{8,12}$/', $normalizedPhone)) {
            throw ValidationException::withMessages([
                'no_telepon' => 'Nomor WhatsApp / telepon tidak valid. Masukkan 9–13 digit nomor Indonesia (contoh: 812-3456-7890).',
            ]);
        }

        $username = $this->generateUniqueUsername($validated['email'], $validated['nama_lengkap']);

        $pengguna = Pengguna::create([
            'username' => $username,
            'email' => strtolower(trim($validated['email'])),
            'password_hash' => Hash::make($validated['password']),
            'nama_lengkap' => trim($validated['nama_lengkap']),
            'no_telepon' => $normalizedPhone,
            'alamat' => trim($validated['alamat']),
            'peran' => 'pelanggan',
            'percobaan_gagal' => 0,
            'terkunci_sampai' => null,
            'dibuat_pada' => now(),
        ]);

        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect()
            ->route('beranda')
            ->with('status', "Selamat datang di Yonik Chocolate, {$pengguna->nama_lengkap}! Akun Anda berhasil dibuat.");
    }

    /**
     * Menormalisasi nomor telepon Indonesia menjadi awalan '08' tanpa spasi atau tanda hubung.
     */
    private function normalizePhoneNumber(string $rawPhone): string
    {
        $digits = preg_replace('/\D+/', '', $rawPhone) ?? '';

        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '0' . $digits;
        }

        return substr($digits, 0, 15);
    }

    /**
     * Menghasilkan username unik (5–30 karakter huruf kecil, angka, atau garis bawah).
     */
    private function generateUniqueUsername(string $email, string $namaLengkap): string
    {
        $baseSource = Str::before($email, '@') ?: $namaLengkap;
        $base = strtolower((string) preg_replace('/[^a-z0-9_]+/i', '_', $baseSource));
        $base = trim($base, '_');

        if (strlen($base) < 5) {
            $base = str_pad($base, 5, '0');
        }

        $base = substr($base, 0, 24);
        $candidate = $base;

        while (Pengguna::where('username', $candidate)->exists()) {
            $suffix = '_' . random_int(100, 9999);
            $candidate = substr($base, 0, 30 - strlen($suffix)) . $suffix;
        }

        return $candidate;
    }

    /**
     * Menampilkan halaman login pelanggan.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->peran === 'pelanggan') {
            return redirect()->route('beranda');
        }

        return view('pelanggan.auth.login');
    }

    /**
     * Memproses login pelanggan menggunakan alamat email dan kata sandi.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.string' => 'Format kata sandi tidak valid.',
            ]
        );

        $pengguna = Pengguna::where('email', $validated['email'])->first();

        // Jika akun adalah admin, arahkan masuk melalui portal Administrator.
        if ($pengguna && $pengguna->peran === 'admin') {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Akun ini terdaftar sebagai Administrator. Silakan masuk melalui tab Administrator.',
                ]);
        }

        // Periksa status penguncian akun sementara.
        if ($pengguna && $pengguna->terkunci_sampai !== null && $pengguna->terkunci_sampai->isFuture()) {
            $sisaMenit = max(1, (int) ceil(now()->diffInSeconds($pengguna->terkunci_sampai) / 60));
            $waktuBerakhir = $pengguna->terkunci_sampai->format('d/m/Y H:i:s');

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => "Akun Anda terkunci sementara karena terlalu banyak percobaan gagal. Silakan coba lagi dalam {$sisaMenit} menit (setelah {$waktuBerakhir}).",
                ]);
        }

        // Verifikasi kredensial pelanggan.
        if (! $pengguna || ! Hash::check($validated['password'], $pengguna->password_hash)) {
            if ($pengguna) {
                $percobaanBaru = ($pengguna->terkunci_sampai !== null && $pengguna->terkunci_sampai->isPast())
                    ? 1
                    : $pengguna->percobaan_gagal + 1;

                $pengguna->percobaan_gagal = $percobaanBaru;

                if ($percobaanBaru >= self::MAX_PERCOBAAN_GAGAL) {
                    $pengguna->terkunci_sampai = now()->addMinutes(self::DURASI_KUNCI_MENIT);
                    $pengguna->save();

                    $waktuBerakhir = $pengguna->terkunci_sampai->format('d/m/Y H:i:s');

                    return back()
                        ->withInput($request->only('email', 'remember'))
                        ->withErrors([
                            'email' => "Login gagal 5 kali berturut-turut. Akun dikunci selama 15 menit hingga {$waktuBerakhir}.",
                        ]);
                }

                $pengguna->save();
            }

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Login gagal. Periksa kembali alamat email dan kata sandi Anda.',
                ]);
        }

        // Login berhasil: reset penghitung gagal dan buka kunci.
        $pengguna->percobaan_gagal = 0;
        $pengguna->terkunci_sampai = null;
        $pengguna->save();

        Auth::login($pengguna, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('beranda'));
    }

    /**
     * Mengakhiri sesi pelanggan.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('beranda')
            ->with('status', 'Anda telah berhasil keluar dari akun Yonik Chocolate.');
    }

    /**
     * Menangani login cepat via Google OAuth (fallback informatif jika belum dikonfigurasi).
     */
    public function redirectToGoogle(): RedirectResponse
    {
        if (empty(config('services.google.client_id'))) {
            return redirect()
                ->route('login')
                ->with('status', 'Login cepat dengan Google belum dikonfigurasi di .env. Silakan masuk menggunakan alamat email dan kata sandi Anda.');
        }

        return redirect()->route('login');
    }
}
