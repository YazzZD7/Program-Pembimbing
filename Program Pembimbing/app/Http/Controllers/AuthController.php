<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Student;
use App\Models\Lecturer;
use App\Models\EducationHistory;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required', // Can be email or NPM/NIP
            'password' => 'required',
        ]);

        $input = $request->email;
        $credentialKey = 'email';

        // Check if input is NOT an email (assume NPM/NIP)
        if (!filter_var($input, FILTER_VALIDATE_EMAIL)) {
            // Try to find student by NIM
            $student = Student::where('nim', $input)->first();
            if ($student) {
                $input = $student->user->email;
            } else {
                // Try to find lecturer by NIP
                $lecturer = Lecturer::where('nip', $input)->first();
                if ($lecturer) {
                    $input = $lecturer->user->email;
                }
            }
        }

        $credentials = [
            'email' => $input,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            
            // Check status
            if ($user->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                $message = $user->status === 'pending' 
                    ? 'Akun Anda sedang menunggu persetujuan admin.' 
                    : 'Akun Anda telah ditolak oleh admin.';
                
                return back()->withErrors([
                    'email' => $message,
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        $user = Auth::user();

        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'dosen':
                return redirect()->route('dosen.dashboard');
            case 'mahasiswa':
                return redirect()->route('mahasiswa.dashboard');
            default:
                Auth::logout();
                return redirect()->route('login');
        }
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validation rules based on role
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:mahasiswa,dosen',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        if ($request->role === 'mahasiswa') {
            $rules['nim'] = 'required|string|unique:students,nim';
            $rules['ipk'] = 'nullable|numeric|min:0|max:4';
            $rules['konsentrasi'] = 'nullable|in:Applied Networking,Applied Database,Interfacing System,Game & Multimedia,Information Technology';
            $rules['tahun_angkatan'] = 'nullable|integer|min:2000|max:2030';
            $rules['gender'] = 'nullable|in:Laki-laki,Perempuan';
        } else if ($request->role === 'dosen') {
            $rules['nip'] = 'required|string|unique:lecturers,nip';
            $rules['nidn'] = 'nullable|string|unique:lecturers,nidn';
            $rules['lectures'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        DB::beginTransaction();
        
        try {
            // Handle photo upload
            $photoPath = null;
            if ($request->hasFile('profile_photo')) {
                $photoPath = $request->file('profile_photo')->store('profile_photos', 'public');
            }

            // Create user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'profile_photo' => $photoPath,
                'status' => 'pending', // Explicitly set to pending
            ]);

            // Create role-specific record
            if ($validated['role'] === 'mahasiswa') {
                Student::create([
                    'user_id' => $user->id,
                    'nim' => $validated['nim'],
                    'study_program' => 'Teknik Informatika', // Default
                    'ipk' => $request->ipk,
                    'konsentrasi' => $request->konsentrasi,
                    'tahun_angkatan' => $request->tahun_angkatan,
                    'gender' => $request->gender,
                ]);
            } else if ($validated['role'] === 'dosen') {
                $lecturer = Lecturer::create([
                    'user_id' => $user->id,
                    'nip' => $validated['nip'],
                    'nidn' => $request->nidn,
                    'lectures' => $request->lectures,
                    'quota' => 0, // Default quota
                ]);

                // Handle education history
                if ($request->has('education')) {
                    foreach ($request->education as $education) {
                        if (!empty($education['degree_level']) || !empty($education['major'])) {
                            EducationHistory::create([
                                'lecturer_id' => $lecturer->id,
                                'degree_level' => $education['degree_level'] ?? null,
                                'major' => $education['major'] ?? null,
                                'university' => $education['university'] ?? null,
                                'graduation_year' => $education['graduation_year'] ?? null,
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            // Disable auto-login
            // Auth::login($user);

            return redirect()->route('login')->with('success', 'Registrasi berhasil! Akun Anda sedang menunggu persetujuan admin untuk dapat login.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete uploaded photo if exists
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }

            return back()->withErrors(['error' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi.'])
                        ->withInput();
        }
    }
}
