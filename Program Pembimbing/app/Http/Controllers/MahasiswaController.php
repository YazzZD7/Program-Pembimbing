<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use App\Models\AdvisorSubmission;
use App\Models\Notification;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $student = auth()->user()->student;
        
        if (!$student) {
            abort(403, 'Student profile not found.');
        }

        $submissions = AdvisorSubmission::where('student_id', $student->id)
            ->with('lecturer.user')
            ->latest()
            ->get();

        $approvedAdvisor = $submissions->where('status', 'approved')->first();
        $canSubmitMore = $student->canSubmitMore();
        $notifications = auth()->user()->notifications()->unread()->latest()->take(5)->get();

        // Get Lecturers for Quota List
        $lecturers = Lecturer::with('user')->get();

        return view('dashboard', compact('student', 'submissions', 'approvedAdvisor', 'canSubmitMore', 'notifications', 'lecturers'));
    }

    public function browseLecturers(Request $request)
    {
        $query = Lecturer::with('user')->where('quota', '>', 0);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('lectures', 'like', "%{$search}%")
                  ->orWhereHas('user', function($subQ) use ($search) {
                      $subQ->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $lecturers = $query->get();

        return view('mahasiswa.browse-lecturers', compact('lecturers'));
    }

    public function submitRequest(Request $request)
    {
        $student = auth()->user()->student;

        // ✅ Check if student has active topic
        if (!$student->hasActiveTopic()) {
            return back()->with('error', 'Anda harus mengisi Topik Saya terlebih dahulu sebelum dapat mengajukan dosen pembimbing.');
        }

        if (!$student->canSubmitMore()) {
            return back()->with('error', 'You have reached the maximum submission limit (3).');
        }

        $validated = $request->validate([
            'lecturer_id' => 'required|exists:lecturers,id',
        ]);

        // Check if already submitted to this lecturer
        $existing = AdvisorSubmission::where('student_id', $student->id)
            ->where('lecturer_id', $validated['lecturer_id'])
            ->exists();

        if ($existing) {
            return back()->with('error', 'You have already submitted a request to this lecturer.');
        }

        // ✅ Get topic from Topik Saya
        $topic = $student->topic;

        // ✅ buat submission dengan topik dari Topik Saya
        $submission = AdvisorSubmission::create([
            'student_id' => $student->id,
            'lecturer_id' => $validated['lecturer_id'],
            'research_topic' => $topic->topik, // Use topic from Topik Saya
            'priority' => 1, // Default priority since we removed the field
            'status' => 'pending',
        ]);

        // ✅ ambil dosen tujuan
        $lecturer = Lecturer::with('user')->find($validated['lecturer_id']);

        // ✅ buat notif ke dosen (ADA LINK langsung ke permintaan)
        if ($lecturer && $lecturer->user) {
            Notification::create([
                'user_id' => $lecturer->user->id,
                'type' => 'new_submission',
                'message' => "Ada pengajuan bimbingan baru dari {$student->user->name}. Topik: {$topic->topik}",
                'data' => [
                    'submission_id' => $submission->id,
                    'student_name' => $student->user->name,
                    'research_topic' => $topic->topik,
                    'priority' => 1,
                    'url' => route('dosen.requests'),
                ],
            ]);
        }

        return redirect()->route('mahasiswa.submissions')->with('success', 'Submission sent successfully!');
    }

    public function submissions()
    {
        $student = auth()->user()->student;
        
        $submissions = AdvisorSubmission::where('student_id', $student->id)
            ->with('lecturer.user')
            ->latest()
            ->get();

        return view('mahasiswa.submissions', compact('submissions'));
    }

    // ✅ hapus submission hanya jika REJECTED
    public function deleteSubmission($id)
    {
        $student = auth()->user()->student;

        $submission = AdvisorSubmission::where('id', $id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        if ($submission->status !== 'rejected') {
            return back()->with('error', 'Pengajuan hanya bisa dihapus jika statusnya DITOLAK.');
        }

        $submission->delete();

        return redirect()->route('mahasiswa.submissions')
            ->with('success', 'Pengajuan yang ditolak berhasil dihapus. Silakan ajukan ke dosen lain.');
    }

    public function notifications()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        return view('mahasiswa.notifications', compact('notifications'));
    }

    public function markNotificationAsRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())->findOrFail($id);
        $notification->markAsRead();

        return back();
    }

    public function showLecturer($id)
    {
        $lecturer = \App\Models\Lecturer::with(['user', 'educationHistories'])->findOrFail($id);
        
        // Calculate available quota
        $lecturer->used_quota = $lecturer->advisorSubmissions()->where('status', 'approved')->count();
        $lecturer->available_quota = max(0, $lecturer->quota - $lecturer->used_quota);

        return response()->json($lecturer);
    }

    public function profile()
    {
        $student = auth()->user()->student;
        return view('mahasiswa.profile', compact('student'));
    }

    public function updateProfile(Request $request)
    {
        $student = auth()->user()->student;
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            // Student specific
            'ipk' => 'nullable|numeric|min:0|max:4',
            'konsentrasi' => 'nullable|in:Applied Networking,Applied Database,Interfacing System,Game & Multimedia,Information Technology',
            'tahun_angkatan' => 'nullable|integer|min:2000|max:2030',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
        ]);

        // Handle profile photo
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($user->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_photo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_photo);
            }
            $user->profile_photo = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        // Update User
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }
        $user->save();

        // Update Student
        $student->update([
            'ipk' => $validated['ipk'],
            'konsentrasi' => $validated['konsentrasi'],
            'tahun_angkatan' => $validated['tahun_angkatan'],
            'gender' => $validated['gender'],
        ]);

        return redirect()->route('mahasiswa.profile')->with('success', 'Profile updated successfully!');
    }

    // ========================================
    // TOPIC MANAGEMENT
    // ========================================
    
    public function topikSaya()
    {
        $student = auth()->user()->student;
        $topic = $student->topic;

        return view('mahasiswa.topik-saya', compact('student', 'topic'));
    }

    public function storeTopik(Request $request)
    {
        $student = auth()->user()->student;

        // Check if student already has an active topic
        if ($student->hasActiveTopic()) {
            return back()->with('error', 'Anda sudah memiliki topik yang aktif. Silakan hubungi admin jika ingin mengubah topik.');
        }

        $validated = $request->validate([
            'topik' => 'required|string|max:1000',
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pembimbing_lapangan' => 'required|string|max:255',
            'alamat_perusahaan' => 'required|string|max:1000',
            'lama_kp' => 'required|integer|min:2|max:4',
        ]);

        \App\Models\StudentTopic::create([
            'student_id' => $student->id,
            'topik' => $validated['topik'],
            'nama_perusahaan' => $validated['nama_perusahaan'],
            'nama_pembimbing_lapangan' => $validated['nama_pembimbing_lapangan'],
            'alamat_perusahaan' => $validated['alamat_perusahaan'],
            'lama_kp' => $validated['lama_kp'],
        ]);

        return redirect()->route('mahasiswa.topik')->with('success', 'Topik berhasil disimpan! Anda sekarang dapat mengajukan dosen pembimbing.');
    }
}
