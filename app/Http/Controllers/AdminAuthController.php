<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    /**
     * Batas maksimal percobaan login gagal sebelum akun dikunci sementara.
     */
    private const MAX_PERCOBAAN_GAGAL = 5;

    /**
     * Durasi penguncian akun dalam menit setelah mencapai batas percobaan gagal.
     */
    private const DURASI_KUNCI_MENIT = 15;

    /**
     * Menampilkan halaman formulir login administrator.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->peran === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Memproses autentikasi administrator Yonik Chocolate.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'username' => ['required', 'string', 'min:5', 'max:30', 'regex:/^[a-z0-9_]+$/'],
                'password' => ['required', 'string'],
            ],
            [
                'username.required' => 'Username admin wajib diisi.',
                'username.string' => 'Format username admin tidak valid.',
                'username.min' => 'Username admin minimal terdiri dari 5 karakter.',
                'username.max' => 'Username admin maksimal terdiri dari 30 karakter.',
                'username.regex' => 'Username admin hanya boleh berisi huruf kecil, angka, atau garis bawah (_).',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.string' => 'Format kata sandi tidak valid.',
            ]
        );

        $pengguna = Pengguna::where('username', $validated['username'])->first();

        // Cek apakah akun sedang dalam masa penguncian sementara.
        if ($pengguna && $pengguna->terkunci_sampai !== null && $pengguna->terkunci_sampai->isFuture()) {
            $waktuBerakhir = $pengguna->terkunci_sampai->format('d/m/Y H:i:s');

            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors([
                    'username' => "Akun terkunci sementara karena terlalu banyak percobaan login gagal. Silakan coba kembali setelah {$waktuBerakhir}.",
                ]);
        }

        // Validasi keberadaan akun, peran admin, dan kecocokan kata sandi.
        if (
            ! $pengguna
            || $pengguna->peran !== 'admin'
            || ! Hash::check($validated['password'], $pengguna->password_hash)
        ) {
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
                        ->withInput($request->only('username', 'remember'))
                        ->withErrors([
                            'username' => "Login gagal 5 kali berturut-turut. Akun dikunci selama 15 menit hingga {$waktuBerakhir}.",
                        ]);
                }

                $pengguna->save();
            }

            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors([
                    'username' => 'Login gagal. Periksa kembali username dan kata sandi administrator Anda.',
                ]);
        }

        // Login berhasil: reset penghitung gagal dan buka kunci jika ada.
        $pengguna->percobaan_gagal = 0;
        $pengguna->terkunci_sampai = null;
        $pengguna->save();

        $remember = $request->boolean('remember');
        Auth::login($pengguna, $remember);

        $request->session()->regenerate();
        $request->session()->put('admin_last_activity', now()->timestamp);

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Mengakhiri sesi administrator dan mengarahkan kembali ke halaman login.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('status', 'Anda telah berhasil keluar dari Portal Administrator.');
    }
}
