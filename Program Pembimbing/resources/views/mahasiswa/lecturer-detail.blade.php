@extends('layouts.app')

@section('title', $lecturer->user->name)

@push('css')
    <script src="https://cdn.tailwindcss.com"></script>
@endpush

@section('content')
<div class="max-w-5xl mx-auto pb-12">
    <!-- Back Button -->
    <a href="{{ route('mahasiswa.browse') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-blue-600 mb-6 transition-colors">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Cari Dosen
    </a>

    <!-- Profile Header Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="h-32 bg-gradient-to-r from-blue-600 to-indigo-600"></div>
        <div class="px-8 pb-8">
            <div class="relative flex justify-between items-end -mt-12 mb-6">
                <div class="flex items-end">
                    <div class="w-32 h-32 rounded-full border-4 border-white shadow-md overflow-hidden bg-white">
                         @if($lecturer->user->profile_photo)
                            <img src="{{ asset('storage/' . $lecturer->user->profile_photo) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-100 text-3xl font-bold text-gray-400">
                                {{ substr($lecturer->user->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="flex gap-3">
                    <button onclick="openChatWith({{ $lecturer->user->id }}, '{{ $lecturer->user->name }}')" class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 font-medium transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        Chat Dosen
                    </button>
                    @if($lecturer->available_quota > 0)
                        <button onclick="openSubmitModal({{ $lecturer->id }}, '{{ $lecturer->user->name }}')" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium shadow-md transition-all transform hover:scale-105">
                            Ajukan Bimbingan
                        </button>
                    @else
                        <button disabled class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed font-medium">
                            Kuota Penuh
                        </button>
                    @endif
                </div>
            </div>

            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $lecturer->user->name }}</h1>
                <p class="text-blue-600 font-medium">{{ $lecturer->user->email }}</p>
                <div class="mt-4 flex flex-wrap gap-4 text-sm text-gray-600">
                    <div class="flex items-center bg-gray-50 px-3 py-1 rounded-full border border-gray-100">
                        <span class="font-semibold mr-2">NIP:</span> {{ $lecturer->nip }}
                    </div>
                    @if($lecturer->nidn)
                    <div class="flex items-center bg-gray-50 px-3 py-1 rounded-full border border-gray-100">
                        <span class="font-semibold mr-2">NIDN:</span> {{ $lecturer->nidn }}
                    </div>
                    @endif
                    <div class="flex items-center bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full border border-emerald-100">
                        <span class="font-semibold mr-2">Sisa Kuota:</span> {{ $lecturer->available_quota }} Mahasiswa
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="md:col-span-2 space-y-8">
            <!-- Expertise -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                    Bidang Keahlian
                </h2>
                <div class="flex flex-wrap gap-2">
                    @foreach(explode(',', $lecturer->lectures) as $skill)
                        @if(trim($skill))
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-medium">{{ trim($skill) }}</span>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Education -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                    Riwayat Pendidikan
                </h2>
                <div class="space-y-6">
                    @forelse($lecturer->educationHistories->sortByDesc('graduation_year') as $edu)
                    <div class="flex relative pl-6 border-l-2 border-gray-200">
                        <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-blue-500 border-4 border-white"></div>
                        <div>
                            <div class="text-sm text-gray-500 font-semibold mb-1">{{ $edu->graduation_year }}</div>
                            <h3 class="text-gray-900 font-bold">{{ $edu->degree_level }} - {{ $edu->major }}</h3>
                            <p class="text-gray-600">{{ $edu->university }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-400 italic">Belum ada data pendidikan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl p-6 text-white shadow-lg">
                <h3 class="font-bold text-lg mb-2">Tertarik Bimbingan?</h3>
                <p class="text-indigo-100 text-sm mb-4">Pastikan topik penelitian Anda sesuai dengan keahlian dosen ini sebelum mengajukan.</p>
                <div class="p-3 bg-white/10 rounded-lg text-sm mb-4">
                    <div class="flex justify-between mb-1">
                        <span>Respon Rata-rata</span>
                        <span class="font-bold">2-3 Hari</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Slot Tersedia</span>
                        <span class="font-bold">{{ $lecturer->available_quota }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Re-use Submit Modal from browse page (include if needed or duplicate) -->
<!-- Same modal code as browse page -->
<div id="submitModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:100; align-items:center; justify-content:center;">
    <div class="modal-content" style="background:white; padding:2rem; border-radius:8px; width:100%; max-width:500px;">
        <h3>Ajukan Bimbingan</h3>
        <p style="margin-bottom:1.5rem; color:#64748b;">Kepada: <span id="lecturerName" style="font-weight:600; color:var(--primary);"></span></p>
        
        <form action="{{ route('mahasiswa.submit') }}" method="POST">
            @csrf
            <input type="hidden" name="lecturer_id" id="lecturerId">
            
            <div class="form-group">
                <label class="form-label">Topik Penelitian</label>
                <textarea name="research_topic" class="form-control" rows="4" required placeholder="Jelaskan secara singkat topik penelitian yang ingin Anda ajukan..."></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Prioritas</label>
                <select name="priority" class="form-control" required>
                    <option value="1">Pilihan 1 (Utama)</option>
                    <option value="2">Pilihan 2</option>
                    <option value="3">Pilihan 3</option>
                </select>
            </div>

            <div class="form-actions" style="display:flex; justify-content:flex-end; gap:1rem; margin-top: 2rem;">
                <button type="button" class="px-4 py-2 border rounded-md" onclick="closeSubmitModal()">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>

@include('components.chat-floating')

<script>
    function openSubmitModal(id, name) {
        document.getElementById('lecturerId').value = id;
        document.getElementById('lecturerName').textContent = name;
        document.getElementById('submitModal').style.display = 'flex';
    }

    function closeSubmitModal() {
        document.getElementById('submitModal').style.display = 'none';
    }
</script>
@endsection
