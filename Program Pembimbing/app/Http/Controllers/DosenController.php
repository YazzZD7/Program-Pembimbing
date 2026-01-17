<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use App\Models\AdvisorSubmission;
use App\Models\Notification;
use App\Models\EducationHistory;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function dashboard()
    {
        $lecturer = auth()->user()->lecturer;
        
        if (!$lecturer) {
            abort(403, 'Lecturer profile not found.');
        }

        $pendingSubmissions = AdvisorSubmission::where('lecturer_id', $lecturer->id)
            ->where('status', 'pending')
            ->with('student.user')
            ->latest()
            ->get();

        $approvedSubmissions = AdvisorSubmission::where('lecturer_id', $lecturer->id)
            ->where('status', 'approved')
            ->with('student.user')
            ->latest()
            ->get();

        $notifications = auth()->user()->notifications()->unread()->latest()->take(5)->get();

        return view('dashboard', compact('lecturer', 'pendingSubmissions', 'approvedSubmissions', 'notifications'));
    }

    public function profile()
    {
        $lecturer = auth()->user()->lecturer;
        $lecturer->load('educationHistories');
        return view('dosen.profile', compact('lecturer'));
    }

    public function updateProfile(Request $request)
    {
        $lecturer = auth()->user()->lecturer;
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            // Dosen specific
            'nidn' => 'nullable|string|unique:lecturers,nidn,' . $lecturer->id,
            'lectures' => 'nullable|string',
            'quota' => 'required|integer|min:0',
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

        // Update Lecturer
        $lecturer->update([
            'nidn' => $validated['nidn'],
            'lectures' => $validated['lectures'],
            'quota' => $validated['quota'],
        ]);

        // Handle Education History Update
        // Logic: You might want to clear old entries and re-add, or handle specific updates. 
        // For simplicity in this turn, we'll re-create if provided, or handle via separate API.
        // But since the form submits education as an array, let's sync.
        
        if ($request->has('education')) {
            // Remove existing
            $lecturer->educationHistories()->delete();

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

        return redirect()->route('dosen.profile')->with('success', 'Profile updated successfully!');
    }

    public function requests()
    {
        $lecturer = auth()->user()->lecturer;
        
        $submissions = AdvisorSubmission::where('lecturer_id', $lecturer->id)
            ->with('student.user')
            ->latest()
            ->paginate(20);

        return view('dosen.requests', compact('submissions'));
    }

    public function approveSubmission($id)
    {
        $submission = AdvisorSubmission::findOrFail($id);
        $lecturer = auth()->user()->lecturer;

        if ($submission->lecturer_id !== $lecturer->id) {
            abort(403);
        }

        if ($submission->status !== 'pending') {
            return back()->with('error', 'Submission has already been processed.');
        }

        if (!$lecturer->hasAvailableQuota()) {
            return back()->with('error', 'You have reached your quota limit.');
        }

        $submission->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        $lecturer->incrementUsedQuota();

        // ✅ AUTO-CANCEL pengajuan pending lainnya
        $otherSubmissions = AdvisorSubmission::where('student_id', $submission->student_id)
            ->where('id', '!=', $submission->id)
            ->where('status', 'pending')
            ->get();

        foreach ($otherSubmissions as $other) {
            $other->update(['status' => 'cancelled']);
        }

        // Send notification to student
        Notification::create([
            'user_id' => $submission->student->user_id,
            'type' => 'submission_approved',
            'message' => "Pengajuan Anda kepada {$lecturer->user->name} telah DISSETUJUI ✅",
            'data' => [
                'submission_id' => $submission->id,
                'lecturer_name' => $lecturer->user->name,
                'status' => 'approved',
                'approved_at' => now()->format('d-m-Y H:i:s'),
                'redirect_url' => '/mahasiswa/submissions',
            ],
        ]);

        return back()->with('success', 'Submission approved successfully!');
    }

    public function rejectSubmission(Request $request, $id)
    {
        $submission = AdvisorSubmission::findOrFail($id);
        $lecturer = auth()->user()->lecturer;

        if ($submission->lecturer_id !== $lecturer->id) {
            abort(403);
        }

        if ($submission->status !== 'pending') {
            return back()->with('error', 'Submission has already been processed.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $submission->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        // Send notification to student
        Notification::create([
            'user_id' => $submission->student->user_id,
            'type' => 'submission_rejected',
            'message' => "Pengajuan Anda kepada {$lecturer->user->name} ditolak. Alasan: {$validated['rejection_reason']}",
            'data' => [
                'lecturer_name' => $lecturer->user->name,
                'rejection_reason' => $validated['rejection_reason'],
                'rejected_at' => now()->format('d-m-Y H:i:s'),
            ],
        ]);

        return back()->with('success', 'Submission rejected.');
    }

    public function students()
    {
        $lecturer = auth()->user()->lecturer;
        
        $students = AdvisorSubmission::where('lecturer_id', $lecturer->id)
            ->where('status', 'approved')
            ->with('student.user')
            ->latest()
            ->get();

        return view('dosen.students', compact('students'));
    }

    public function notifications()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        return view('dosen.notifications', compact('notifications'));
    }

    public function markNotificationAsRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())->findOrFail($id);
        $notification->markAsRead();

        return back();
    }

    // ========================================
    // STUDENT TOPIC VIEWING
    // ========================================

    public function getStudentTopic($id)
    {
        $student = \App\Models\Student::with(['topic', 'user'])->findOrFail($id);

        if (!$student->topic) {
            return response()->json(['error' => 'Student belum mengisi topik'], 404);
        }

        // Return both student and topic info
        return response()->json([
            'student' => [
                'name' => $student->user->name,
                'nim' => $student->nim,
                'email' => $student->user->email,
            ],
            'topik' => $student->topic->topik,
            'nama_perusahaan' => $student->topic->nama_perusahaan,
            'nama_pembimbing_lapangan' => $student->topic->nama_pembimbing_lapangan,
            'alamat_perusahaan' => $student->topic->alamat_perusahaan,
            'lama_kp' => $student->topic->lama_kp,
        ]);
    }
}
