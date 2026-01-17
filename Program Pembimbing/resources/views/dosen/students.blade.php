@extends('layouts.app')

@section('title', 'Mahasiswa Bimbingan')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/dosen-dashboard.css') }}">
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1>Mahasiswa Bimbingan</h1>
        <p>Daftar mahasiswa yang sedang Anda bimbing</p>
    </div>
</div>

<div class="card">
    @if($students->count() > 0)
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Topik Penelitian</th>
                        <th>Tanggal Disetujui</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $submission)
                    <tr>
                        <td>
                            <div class="user-cell">
                                <div class="avatar-sm" style="width: 40px; height: 40px; overflow: hidden; background: #e2e8f0; border-radius: 50%; flex-shrink: 0;">
                                    @if($submission->student->user->profile_photo)
                                        <img src="{{ asset('storage/' . $submission->student->user->profile_photo) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <svg width="100%" height="100%" viewBox="0 0 24 24" fill="#94a3b8">
                                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-medium">{{ $submission->student->user->name }}</div>
                                    <div class="text-sm text-light">{{ $submission->student->nim }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $submission->student->study_program }}</td>
                        <td style="max-width: 300px;">
                            <div class="text-sm">{{ $submission->research_topic }}</div>
                        </td>
                        <td>{{ $submission->approved_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-success">Aktif</span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-info" onclick="showStudentDetail({{ $submission->student->id }})">Detail</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <p>Belum ada mahasiswa bimbingan yang aktif.</p>
        </div>
    @endif
</div>

<!-- Student Detail Modal (sama seperti di requests) -->
<div id="studentDetailModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:1001; align-items:center; justify-content:center;">
    <div class="modal-content" style="background:white; padding:0; border-radius:20px; width:100%; max-width:600px; max-height:85vh; overflow-y:auto; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
        <div style="background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%); padding: 2rem; border-bottom: 2px solid #e2e8f0; border-radius: 20px 20px 0 0; position: relative;">
            <button onclick="closeStudentDetail()" style="position: absolute; top: 1rem; right: 1rem; background: white; border: 1px solid #e2e8f0; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #64748b;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <h3 style="font-size: 1.5rem; font-weight: 800; color: #1e293b; margin: 0 0 0.5rem 0;">Detail Mahasiswa</h3>
            <p style="color: #64748b; margin: 0; font-size: 0.9rem;">Informasi lengkap mahasiswa dan topik KP</p>
        </div>

        <div style="padding: 2rem;">
            <div style="background: linear-gradient(135deg, #f0f9ff 0%, #ffffff 100%); padding: 1.5rem; border-radius: 12px; margin-bottom: 1.5rem; border: 1px solid #e0f2fe;">
                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #0284c7; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Informasi Mahasiswa
                </div>
                <div style="display: grid; grid-template-columns: 120px 1fr; gap: 0.75rem; font-size: 0.95rem;">
                    <div style="color: #64748b; font-weight: 500;">Nama:</div>
                    <div id="detail-student-name" style="color: #1e293b; font-weight: 600;">-</div>
                    
                    <div style="color: #64748b; font-weight: 500;">NIM:</div>
                    <div id="detail-student-nim" style="color: #1e293b; font-weight: 600;">-</div>
                    
                    <div style="color: #64748b; font-weight: 500;">Email:</div>
                    <div id="detail-student-email" style="color: #1e293b; font-weight: 600;">-</div>
                </div>
            </div>

            <div style="background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 100%); padding: 1.5rem; border-radius: 12px; border: 1px solid #d1fae5;">
                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #059669; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Topik Kerja Praktek
                </div>
                
                <div id="topic-content">
                    <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #d1fae5;">
                        <div style="font-size: 0.75rem; color: #059669; font-weight: 600; margin-bottom: 0.25rem;">TOPIK</div>
                        <div id="detail-topik" style="color: #1e293b; font-weight: 500;">-</div>
                    </div>
                    
                    <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #d1fae5;">
                        <div style="font-size: 0.75rem; color: #059669; font-weight: 600; margin-bottom: 0.25rem;">PERUSAHAAN</div>
                        <div id="detail-perusahaan" style="color: #1e293b; font-weight: 500;">-</div>
                    </div>
                    
                    <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #d1fae5;">
                        <div style="font-size: 0.75rem; color: #059669; font-weight: 600; margin-bottom: 0.25rem;">PEMBIMBING LAPANGAN</div>
                        <div id="detail-pembimbing" style="color: #1e293b; font-weight: 500;">-</div>
                    </div>
                    
                    <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #d1fae5;">
                        <div style="font-size: 0.75rem; color: #059669; font-weight: 600; margin-bottom: 0.25rem;">ALAMAT PERUSAHAAN</div>
                        <div id="detail-alamat" style="color: #1e293b; font-weight: 500;">-</div>
                    </div>
                    
                    <div>
                        <div style="font-size: 0.75rem; color: #059669; font-weight: 600; margin-bottom: 0.25rem;">DURASI KP</div>
                        <div id="detail-lama" style="color: #1e293b; font-weight: 500;">-</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    async function showStudentDetail(studentId) {
        const modal = document.getElementById('studentDetailModal');
        modal.style.display = 'flex';
        
        try {
            const response = await fetch(`/dosen/students/${studentId}/topic`);
            const data = await response.json();
            
            // Fill student info
            document.getElementById('detail-student-name').textContent = data.student?.name || '-';
            document.getElementById('detail-student-nim').textContent = data.student?.nim || '-';
            document.getElementById('detail-student-email').textContent = data.student?.email || '-';
            
            // Fill topic info
            document.getElementById('detail-topik').textContent = data.topik || '-';
            document.getElementById('detail-perusahaan').textContent = data.nama_perusahaan || '-';
            document.getElementById('detail-pembimbing').textContent = data.nama_pembimbing_lapangan || '-';
            document.getElementById('detail-alamat').textContent = data.alamat_perusahaan || '-';
            document.getElementById('detail-lama').textContent = data.lama_kp ? `${data.lama_kp} Bulan` : '-';
        } catch (error) {
            console.error('Error:', error);
            document.getElementById('topic-content').innerHTML = '<p style="color: #ef4444; text-align: center;">Gagal memuat data topik</p>';
        }
    }

    function closeStudentDetail() {
        document.getElementById('studentDetailModal').style.display = 'none';
    }
</script>
@endpush
@endsection
