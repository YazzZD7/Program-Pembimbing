@extends('layouts.app')

@section('title', 'Topik Saya')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/mahasiswa-dashboard.css') }}">
    <style>
        .topic-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .topic-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .topic-header {
            background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
            border-bottom: 2px solid #e2e8f0;
            margin: -2.5rem -2.5rem 2rem -2.5rem;
            padding: 2rem 2.5rem;
            border-radius: 20px 20px 0 0;
        }

        .topic-header h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1e293b;
            margin: 0 0 0.5rem 0;
        }

        .topic-header p {
            color: #64748b;
            margin: 0;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-label span {
            color: #ef4444;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1.5px solid #d1d5db;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .existing-topic {
            background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 100%);
            border: 2px solid #059669;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .existing-topic h3 {
            color: #047857;
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0 0 1.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .topic-detail {
            margin-bottom: 1.25rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #d1fae5;
        }

        .topic-detail:last-child {
            border-bottom: none;
            padding-bottom: 0;
            margin-bottom: 0;
        }

        .topic-detail-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #059669;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .topic-detail-value {
            color: #1e293b;
            font-size: 1rem;
            font-weight: 500;
        }

        .cancelled-notice {
            background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%);
            border: 2px solid #ef4444;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: start;
            gap: 1rem;
        }

        .cancelled-notice-icon {
            font-size: 1.5rem;
        }

        .cancelled-notice-content h4 {
            color: #b91c1c;
            font-size: 1.1rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
        }

        .cancelled-notice-content p {
            color: #64748b;
            margin: 0;
            font-size: 0.9rem;
        }
    </style>
@endpush

@section('content')
<div class="topic-container">
    <div class="topic-card">
        <div class="topic-header">
            <h2>📋 Topik KP Saya</h2>
            <p>Lengkapi informasi topik Kerja Praktek Anda sebelum mengajukan dosen pembimbing</p>
        </div>

        @if($topic && $topic->isActive())
            <!-- Show Existing Topic (Read-only) -->
            <div class="existing-topic">
                <h3>
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Topik Anda Sudah Tersimpan
                </h3>
                
                <div class="topic-detail">
                    <div class="topic-detail-label">Topik KP</div>
                    <div class="topic-detail-value">{{ $topic->topik }}</div>
                </div>

                <div class="topic-detail">
                    <div class="topic-detail-label">Nama Perusahaan</div>
                    <div class="topic-detail-value">{{ $topic->nama_perusahaan }}</div>
                </div>

                <div class="topic-detail">
                    <div class="topic-detail-label">Nama Pembimbing Lapangan</div>
                    <div class="topic-detail-value">{{ $topic->nama_pembimbing_lapangan }}</div>
                </div>

                <div class="topic-detail">
                    <div class="topic-detail-label">Alamat Perusahaan</div>
                    <div class="topic-detail-value">{{ $topic->alamat_perusahaan }}</div>
                </div>

                <div class="topic-detail">
                    <div class="topic-detail-label">Lama KP</div>
                    <div class="topic-detail-value">{{ $topic->lama_kp }} Bulan</div>
                </div>

                <p style="margin-top: 1.5rem; color: #64748b; font-size: 0.9rem; font-style: italic;">
                    💡 Jika ingin mengubah topik, silakan hubungi Admin.
                </p>
            </div>
        @else
            @if($topic && $topic->is_cancelled)
                <!-- Show Cancellation Notice -->
                <div class="cancelled-notice">
                    <div class="cancelled-notice-icon">⚠️</div>
                    <div class="cancelled-notice-content">
                        <h4>Topik Anda Telah Dibatalkan</h4>
                        <p>Topik KP Anda telah dibatalkan oleh Admin pada {{ $topic->cancelled_at->format('d M Y, H:i') }}. Silakan isi topik baru di bawah ini.</p>
                    </div>
                </div>
            @endif

            <!-- Show Topic Form -->
            <form action="{{ route('mahasiswa.topik.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Topik KP <span>*</span></label>
                    <textarea name="topik" class="form-control" rows="3" required placeholder="Contoh: Sistem Informasi Manajemen Inventory Berbasis Web">{{ old('topik') }}</textarea>
                    @error('topik')
                        <span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Perusahaan <span>*</span></label>
                    <input type="text" name="nama_perusahaan" class="form-control" required placeholder="PT. ABC Indonesia" value="{{ old('nama_perusahaan') }}">
                    @error('nama_perusahaan')
                        <span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Pembimbing Lapangan <span>*</span></label>
                    <input type="text" name="nama_pembimbing_lapangan" class="form-control" required placeholder="Budi Santoso, ST." value="{{ old('nama_pembimbing_lapangan') }}">
                    @error('nama_pembimbing_lapangan')
                        <span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Perusahaan <span>*</span></label>
                    <textarea name="alamat_perusahaan" class="form-control" rows="2" required placeholder="Jl. Sudirman No. 123, Bandung, Jawa Barat">{{ old('alamat_perusahaan') }}</textarea>
                    @error('alamat_perusahaan')
                        <span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Lama Melakukan KP <span>*</span></label>
                    <select name="lama_kp" class="form-control" required>
                        <option value="">Pilih Durasi...</option>
                        <option value="2" {{ old('lama_kp') == 2 ? 'selected' : '' }}>2 Bulan</option>
                        <option value="3" {{ old('lama_kp') == 3 ? 'selected' : '' }}>3 Bulan</option>
                        <option value="4" {{ old('lama_kp') == 4 ? 'selected' : '' }}>4 Bulan</option>
                    </select>
                    @error('lama_kp')
                        <span style="color: #ef4444; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-top: 2.5rem; display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn-submit">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Topik
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
