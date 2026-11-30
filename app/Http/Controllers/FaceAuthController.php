<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LoginLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class FaceAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login-face');
    }

    // Pengecekan data & status lockout mahasiswa secara realtime
    public function checkStudentStatus(Request $request)
    {
        $email = trim($request->get('email'));
        $user = User::where('email_kampus', $email)->where('role', 'user')->first();

        if (! $user) {
            return response()->json(['found' => false]);
        }

        $now = Carbon::now();
        $isLocked = false;
        $remainingSeconds = 0;

        if ($user->face_lockout_until && $user->face_lockout_until->isFuture()) {
            $isLocked = true;
            $remainingSeconds = $now->diffInSeconds($user->face_lockout_until);
        }

        // Tombol sandi HANYA BOLEH AKTIF setelah 2 periode gagal (minimal 6 kali percobaan)
        $allowPasswordFallback = ($user->face_failed_attempts >= 6);

        return response()->json([
            'found'                  => true,
            'nama'                   => $user->nama,
            'jurusan'                => $user->jurusan,
            'prodi'                  => $user->program_studi,
            'jenjang'                => $user->jenjang,
            'has_face'               => ! empty($user->face_descriptor),
            'is_locked'              => $isLocked,
            'remaining_seconds'      => $remainingSeconds,
            'failed_attempts'        => $user->face_failed_attempts,
            'allow_password_fallback'=> $allowPasswordFallback,
        ]);
    }

    public function showRegistrationForm()
    {
        return view('auth.face-registration');
    }

    public function storeFaceDescriptor(Request $request)
    {
        $request->validate([
            'descriptor' => 'required|array|size:128',
        ]);

        $user = User::find(Auth::id());
        
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Sesi login telah habis. Silakan login kembali.'], 401);
        }

        $user->face_descriptor = Crypt::encryptString(json_encode($request->descriptor));
        $user->save();

        return response()->json([
            'status'   => 'success',
            'message'  => 'Biometrik wajah berhasil didaftarkan!',
            'redirect' => route('user.home'),
        ]);
    }

    // Verifikasi Wajah + 4 Gerakan Liveness
    public function verifyFace(Request $request)
    {
        // Validasi input aman (selalu menghasilkan respon JSON)
        $validator = Validator::make($request->all(), [
            'email_kampus'     => 'required|email',
            'descriptor'       => 'required|array',
            'liveness_verified'=> 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data verifikasi tidak lengkap atau tidak valid.',
                'errors'  => $validator->errors()
            ], 422);
        }

        $email = trim($request->input('email_kampus'));
        $user = User::where('email_kampus', $email)->where('role', 'user')->first();

        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Akun mahasiswa tidak ditemukan.'], 404);
        }
        if (! ($user->is_active ?? true)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akun Anda sedang dinonaktifkan oleh Administrator. Silakan hubungi bagian Tata Usaha.',
            ], 403);
        }
        if (empty($user->face_descriptor)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Wajah belum terdaftar pada akun ini. Silakan lakukan pendaftaran wajah terlebih dahulu.',
            ], 400);
        }

        // Cek jika akun masih dalam status hukuman waktu (Lockout)
        $now = Carbon::now();
        if ($user->face_lockout_until && $user->face_lockout_until->isFuture()) {
            $sisaDetik = $now->diffInSeconds($user->face_lockout_until);
            return response()->json([
                'status'           => 'locked',
                'message'          => 'Akun Anda sedang terkunci sementara karena salah 3 kali.',
                'remaining_seconds'=> $sisaDetik,
            ], 423);
        }

        // Dekripsi Vektor Wajah dengan Pengaman Anti-Crash
        try {
            $decryptedRaw = Crypt::decryptString($user->face_descriptor);
            $storedDescriptor = json_decode($decryptedRaw, true);

            if (! is_array($storedDescriptor) || count($storedDescriptor) !== 128) {
                throw new \Exception('Vektor biometrik rusak');
            }
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data biometrik wajah di database tidak dapat didekripsi. Silakan daftarkan ulang wajah Anda.',
            ], 500);
        }

        // Hitung Jarak Euclidean Kemiripan Wajah
        $distance = $this->calculateEuclideanDistance($storedDescriptor, $request->input('descriptor'));

        // Ambang batas kemiripan (<= 0.45 orang yang sama)
        if ($distance <= 0.45) {
            // BERHASIL LOGIN
            $user->face_failed_attempts = 0;
            $user->face_lockout_until = null;
            $user->save();

            LoginLog::create([
                'user_id'      => $user->id,
                'ip_address'   => $request->ip(),
                'user_agent'   => $request->userAgent(),
                'login_method' => 'face_recognition',
                'status'       => 'success',
            ]);

            Auth::login($user, true);
            $request->session()->regenerate();
            $request->session()->save();

            return response()->json([
                'status'   => 'success',
                'message'  => 'Otentikasi biometrik berhasil!',
                'redirect' => route('user.home'),
            ]);
        } else {
            // GAGAL
            $user->increment('face_failed_attempts');

            LoginLog::create([
                'user_id'      => $user->id,
                'ip_address'   => $request->ip(),
                'user_agent'   => $request->userAgent(),
                'login_method' => 'face_recognition',
                'status'       => 'failed',
            ]);

            // Periode 1: Gagal 3 kali berturut-turut -> Kunci sementara
            if ($user->face_failed_attempts == 3) {
                $user->face_lockout_until = Carbon::now()->addMinutes($user->lockout_duration_minutes);
                $user->save();

                return response()->json([
                    'status'           => 'locked',
                    'message'          => "Wajah tidak cocok 3 kali. Akun Anda dikunci sementara.",
                    'remaining_seconds'=> $user->lockout_duration_minutes * 60,
                    'allow_fallback'   => false,
                ], 423);
            }

            // Periode 2: Gagal 6 kali (2 periode) -> Kunci dan Buka Tombol Sandi Manual
            if ($user->face_failed_attempts >= 6) {
                $user->face_lockout_until = Carbon::now()->addMinutes($user->lockout_duration_minutes);
                $user->save();

                return response()->json([
                    'status'           => 'locked',
                    'message'          => "Gagal dalam 2 periode. Opsi login kata sandi manual telah dibuka.",
                    'remaining_seconds'=> $user->lockout_duration_minutes * 60,
                    'allow_fallback'   => true,
                ], 423);
            }

            $sisaKesempatan = 3 - ($user->face_failed_attempts % 3);
            return response()->json([
                'status'         => 'failed',
                'message'        => "Wajah tidak cocok! Sisa percobaan periode ini: {$sisaKesempatan} kali.",
                'attempts'       => $user->face_failed_attempts,
                'allow_fallback' => ($user->face_failed_attempts >= 6),
            ], 401);
        }
    }

    private function calculateEuclideanDistance(array $arr1, array $arr2): float
    {
        $sum = 0.0;
        for ($i = 0; $i < 128; $i++) {
            $diff = $arr1[$i] - $arr2[$i];
            $sum += $diff * $diff;
        }
        return sqrt($sum);
    }
}