@extends('layouts.app')

@section('title', 'Cari Dosen Pembimbing')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/mahasiswa-dashboard.css') }}">
    <style>
        .lecturer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        .lecturer-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            position: relative;
            overflow: hidden;
        }
        .lecturer-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .lecturer-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .lecturer-card:hover::before {
            opacity: 1;
        }
        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .info h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }
        .info-meta {
            font-size: 0.8rem;
            color: #64748b;
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
        }
        .expertise-section {
            margin: 1rem 0;
            flex: 1;
        }
        .expertise-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .tag {
            background: #f1f5f9;
            color: #475569;
            padding: 0.25rem 0.75rem;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 500;
            transition: background 0.2s;
        }
        .tag:hover {
            background: #e2e8f0;
        }
        .actions {
            margin-top: 1.5rem;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 0.75rem;
        }
        .btn-detail {
            text-align: center;
            background: #f8fafc;
            color: #334155;
            border: 1px solid #e2e8f0;
            padding: 0.6rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s;
            cursor: pointer;
        }
        .btn-detail:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }
        .btn-chat {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            background: #eff6ff;
            color: #3b82f6;
            border: 1px solid #dbeafe;
            border-radius: 8px;
            transition: all 0.2s;
            cursor: pointer;
        }
        .btn-chat:hover {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }
        .search-container {
            position: relative;
            max-width: 600px;
            margin: 0 auto 3rem;
        }
        .search-input {
            width: 100%;
            padding: 1.2rem 1.5rem;
            padding-right: 4rem;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            font-size: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.2s;
        }
        .search-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        .search-btn {
            position: absolute;
            right: 8px;
            top: 8px;
            bottom: 8px;
            background: #3b82f6;
            color: white;
            border: none;
            padding: 0 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }
        .search-btn:hover {
            background: #2563eb;
        }

        /* Detail Modal Styles */
        .detail-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .detail-modal-content {
            background: white;
            width: 100%;
            max-width: 700px;
            border-radius: 20px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: modalSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes modalSlideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
            padding: 2rem;
            border-bottom: 1px solid #e2e8f0;
            position: relative;
        }

        .close-modal-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: white;
            border: 1px solid #e2e8f0;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #64748b;
            transition: all 0.2s;
        }
        
        .close-modal-btn:hover {
            background: #cbd5e1;
            color: #334155;
        }

        .modal-body {
            padding: 2rem;
        }

        .detail-section {
            margin-bottom: 2rem;
        }

        .detail-title {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .edu-timeline {
            position: relative;
            padding-left: 1.5rem;
        }

        .edu-timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 5px;
            bottom: 5px;
            width: 2px;
            background: #e2e8f0;
        }

        .edu-item {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .edu-dot {
            position: absolute;
            left: -1.5rem;
            top: 5px;
            width: 10px;
            height: 10px;
            background: #3b82f6;
            border: 2px solid white;
            border-radius: 50%;
            margin-left: -4px;
            box-shadow: 0 0 0 2px #bfdbfe;
        }
    </style>
@endpush

@section('content')
<div class="page-header" style="text-align: center; padding-top: 2rem;">
    <h1 style="font-size: 2.25rem; margin-bottom: 0.5rem; font-weight: 800; background: linear-gradient(to right, #1e293b, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
        Dosen Pembimbing
    </h1>
    <p style="color: #64748b; font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
        Temukan mentor yang tepat untuk membimbing skripsi Anda menuju kesuksesan.
    </p>
</div>

<form action="{{ route('mahasiswa.browse') }}" method="GET" class="search-container">
    <input type="text" name="search" class="search-input" placeholder="Cari nama, NIP, atau keahlian..." value="{{ request('search') }}">
    <button type="submit" class="search-btn">Cari</button>
</form>

<div class="lecturer-grid">
    @forelse($lecturers as $lecturer)
    <div class="lecturer-card">
        <div class="card-header">
            @if($lecturer->user->profile_photo)
                <img src="{{ asset('storage/' . $lecturer->user->profile_photo) }}" alt="" class="avatar">
            @else
                <div class="avatar" style="background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: #64748b;">
                    {{ substr($lecturer->user->name, 0, 1) }}
                </div>
            @endif
            <div class="info">
                <h3>{{ $lecturer->user->name }}</h3>
                <div class="info-meta">
                    <span>NIP: {{ $lecturer->nip }}</span>
                    <span>NIDN: {{ $lecturer->nidn ?? '-' }}</span>
                </div>
            </div>
        </div>
        
        <div class="expertise-section">
            <div class="expertise-label">Bidang Keahlian</div>
            <div class="tags">
                @foreach(explode(',', $lecturer->lectures) as $skill)
                    @if(trim($skill))
                        <span class="tag">{{ trim($skill) }}</span>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="text-sm text-gray-500 mb-2">
            <i class="fas fa-envelope mr-1"></i> {{ $lecturer->user->email }}
        </div>

        <div class="actions">
            <!-- Updated Detail Button to trigger Modal -->
            <button onclick="openDetailModal({{ $lecturer->id }})" class="btn-detail">
                Lihat Detail Profile
            </button>
            <button class="btn-chat" onclick="openChatWith({{ $lecturer->user->id }}, '{{ $lecturer->user->name }}')">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
            </button>
        </div>
    </div>
    @empty
    <div style="grid-column: 1/-1; text-align: center; padding: 4rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">🔍</div>
        <h3 style="color: #1e293b; font-weight: 600;">Tidak ditemukan</h3>
        <p style="color: #64748b;">Coba kata kunci lain atau reset pencarian Anda.</p>
    </div>
    @endforelse
</div>



<!-- Detail Modal -->
<div id="detailModal" class="detail-modal-overlay">
    <div class="detail-modal-content">
        <div class="modal-header">
            <button class="close-modal-btn" onclick="closeDetailModal()">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div style="display: flex; gap: 1.5rem; align-items: center;">
                <div id="modal-avatar-container" class="avatar" style="width: 80px; height: 80px; min-width: 80px; font-size: 2rem; display: flex; align-items: center; justify-content: center; background: #e2e8f0; color: #64748b;">
                </div>
                <div>
                    <h2 id="modal-name" style="font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 0.25rem;">Loading...</h2>
                    <p id="modal-email" style="color: #3b82f6; font-weight: 500;">...</p>
                    <div style="display: flex; gap: 1rem; margin-top: 0.5rem; font-size: 0.85rem; color: #64748b;">
                        <span id="modal-nip">NIP: ...</span>
                        <span id="modal-quota" class="tag" style="background: #ecfdf5; color: #059669;">Quota: ...</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-body">
            <!-- Expertise -->
            <div class="detail-section">
                <div class="detail-title">
                    <svg width="18" height="18" fill="none" stroke="#3b82f6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                    Bidang Keahlian
                </div>
                <div id="modal-expertise" class="tags">
                </div>
            </div>

            <!-- Education -->
            <div class="detail-section">
                <div class="detail-title">
                    <svg width="18" height="18" fill="none" stroke="#3b82f6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                    Riwayat Pendidikan
                </div>
                <div id="modal-education" class="edu-timeline">
                </div>
            </div>
            </div>

            <!-- Actions -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem; border-top: 1px solid #e2e8f0; padding-top: 1.5rem;">
                <button type="button" class="btn-detail" onclick="closeDetailModal()">Tutup</button>
                <div id="modal-action-container">
                    <!-- Submit button injected -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Submit Modal -->
<div id="submitModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1100; align-items:center; justify-content:center;">
    <div class="modal-content" style="background:white; padding:2.5rem; border-radius:16px; width:100%; max-width:500px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="width: 64px; height: 64px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <svg width="32" height="32" fill="none" stroke="white" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin: 0 0 0.5rem 0;">Konfirmasi Pengajuan</h3>
            <p style="color: #64748b; margin: 0; font-size: 0.95rem;">Apakah Anda yakin ingin mengajukan</p>
        </div>
        
        <div style="background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border: 1px solid #dbeafe;">
            <p style="margin: 0; color: #1e293b; font-size: 1.1rem; font-weight: 600; text-align: center;">
                <span id="submitLecturerName" style="color: #3b82f6;"></span>
            </p>
            <p style="margin: 0.5rem 0 0 0; color: #64748b; font-size: 0.9rem; text-align: center;">
                sebagai Dosen Pembimbing Anda?
            </p>
        </div>
        
        <form action="{{ route('mahasiswa.submit') }}" method="POST">
            @csrf
            <input type="hidden" name="lecturer_id" id="submitLecturerId">

            <div class="form-actions" style="display:flex; justify-content:center; gap:1rem; margin-top: 2rem;">
                <button type="button" class="btn-detail" onclick="closeSubmitModal()" style="padding: 0.75rem 2rem; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;">Batal</button>
                <button type="submit" class="btn-detail" style="padding: 0.75rem 2rem; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);">Ya, Ajukan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openDetailModal(id) {
        const modal = document.querySelector('#detailModal');
        modal.style.display = 'flex';
        
        // Show loading state
        document.querySelector('#modal-name').innerText = 'Loading...';

        // Fetch Data
        fetch(`/mahasiswa/lecturer/${id}`)
            .then(res => res.json())
            .then(data => {
                // Populate Modal
                document.querySelector('#modal-name').innerText = data.user.name;
                document.querySelector('#modal-email').innerText = data.user.email;
                document.querySelector('#modal-nip').innerText = `NIP: ${data.nip}`;
                document.querySelector('#modal-quota').innerText = `Sisa Kuota: ${data.available_quota}`;
                
                // Avatar
                const avatarContainer = document.querySelector('#modal-avatar-container');
                if(data.user.profile_photo) {
                    avatarContainer.innerHTML = `<img src="/storage/${data.user.profile_photo}" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">`;
                } else {
                    avatarContainer.innerHTML = data.user.name.charAt(0);
                }

                // Expertise
                const expertiseContainer = document.querySelector('#modal-expertise');
                if (data.lectures) {
                    expertiseContainer.innerHTML = data.lectures.split(',').map(skill => 
                        `<span class="tag">${skill.trim()}</span>`
                    ).join('');
                } else {
                    expertiseContainer.innerHTML = '<span class="text-gray-400 italic">Belum ada data</span>';
                }

                // Education
                const eduContainer = document.querySelector('#modal-education');
                if (data.education_histories && data.education_histories.length > 0) {
                    eduContainer.innerHTML = data.education_histories
                        .sort((a, b) => b.graduation_year - a.graduation_year)
                        .map(edu => `
                        <div class="edu-item">
                            <div class="edu-dot"></div>
                            <div style="font-weight:700; color:#1e293b;">${edu.degree_level} - ${edu.major}</div>
                            <div style="color:#64748b; font-size:0.9rem;">${edu.university}, ${edu.graduation_year}</div>
                        </div>
                    `).join('');
                } else {
                    eduContainer.innerHTML = '<p class="text-gray-400 italic">Belum ada data pendidikan.</p>';
                }

                // Action Button
                const actionContainer = document.querySelector('#modal-action-container');
                if (data.available_quota > 0) {
                    actionContainer.innerHTML = `<button onclick="openSubmitModal(${data.id}, '${data.user.name}')" class="btn-detail" style="background: #3b82f6; color: white;">Ajukan Bimbingan</button>`;
                } else {
                    actionContainer.innerHTML = `<button disabled class="btn-detail" style="opacity:0.6; cursor:not-allowed;">Kuota Penuh</button>`;
                }
            })
            .catch(err => {
                console.error(err);
                alert('Gagal memuat detail dosen');
                closeDetailModal();
            });
    }

    function closeDetailModal() {
        document.querySelector('#detailModal').style.display = 'none';
    }

    // Submit Modal Logic
    function openSubmitModal(id, name) {
        // Close detail modal if open
        closeDetailModal();
        
        document.getElementById('submitLecturerId').value = id;
        document.getElementById('submitLecturerName').textContent = name;
        document.getElementById('submitModal').style.display = 'flex';
    }

    function closeSubmitModal() {
        document.getElementById('submitModal').style.display = 'none';
    }
</script>
@endpush
@endsection
