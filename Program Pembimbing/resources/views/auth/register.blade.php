@extends('layouts.app')

@section('title', 'Register')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        /* Specific overrides for this page logic */
        .conditional-fields {
            display: none;
        }
        
        .conditional-fields.active {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.25rem;
            grid-column: span 2;
        }

        @media (max-width: 768px) {
            .conditional-fields.active {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-content">
            <div class="auth-header">
                <h1>Daftar Akun Baru</h1>
                <p>Universitas Widyatama</p>
            </div>

            <!-- Role Selector -->
            <div class="role-selector">
                <label class="role-option active" id="role-mahasiswa-btn">
                    <input type="radio" name="role_preview" value="mahasiswa" checked>
                    <h3>Mahasiswa</h3>
                </label>
                <label class="role-option" id="role-dosen-btn">
                    <input type="radio" name="role_preview" value="dosen">
                    <h3>Dosen</h3>
                </label>
            </div>

            <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="auth-form" id="registerForm">
                @csrf
                <input type="hidden" name="role" id="selected-role" value="mahasiswa">

                <!-- Basic Info -->
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" required autofocus placeholder="Contoh: John Doe">
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" required placeholder="your.email@widyatama.ac.id">
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Photo Upload - Full Width -->
                <div class="form-group full-width">
                    <label for="profile_photo" class="form-label">Foto Profil</label>
                    <div class="file-upload-wrapper">
                        <label for="profile_photo" class="file-upload-label" id="photo-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span id="photo-text">Klik untuk upload foto profil</span>
                            <span style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.25rem;">Format: JPG, PNG (Max. 2MB)</span>
                        </label>
                        <input type="file" name="profile_photo" id="profile_photo" accept="image/*" style="display:none;">
                        
                        <div class="photo-preview" id="photo-preview" style="display: none;">
                            <img src="" alt="Preview" id="preview-img">
                        </div>
                    </div>
                    @error('profile_photo')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Mahasiswa Fields -->
                <div class="conditional-fields active" id="mahasiswa-fields">
                    <div class="form-group">
                        <label for="nim" class="form-label">NIM / NPM <span class="text-danger">*</span></label>
                        <input type="text" name="nim" id="nim" class="form-control @error('nim') is-invalid @enderror" 
                               value="{{ old('nim') }}" placeholder="Contoh: 2110010123">
                        @error('nim')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="ipk" class="form-label">IPK</label>
                        <input type="number" name="ipk" id="ipk" class="form-control @error('ipk') is-invalid @enderror" 
                               value="{{ old('ipk') }}" step="0.01" min="0" max="4" placeholder="3.50">
                        @error('ipk')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tahun_angkatan" class="form-label">Angkatan</label>
                        <input type="number" name="tahun_angkatan" id="tahun_angkatan" class="form-control @error('tahun_angkatan') is-invalid @enderror" 
                               value="{{ old('tahun_angkatan') }}" min="2000" max="2030" placeholder="2021">
                        @error('tahun_angkatan')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="konsentrasi" class="form-label">Konsentrasi</label>
                        <select name="konsentrasi" id="konsentrasi" class="form-control @error('konsentrasi') is-invalid @enderror">
                            <option value="">Pilih Konsentrasi</option>
                            <option value="Applied Networking" {{ old('konsentrasi') == 'Applied Networking' ? 'selected' : '' }}>Applied Networking</option>
                            <option value="Applied Database" {{ old('konsentrasi') == 'Applied Database' ? 'selected' : '' }}>Applied Database</option>
                            <option value="Interfacing System" {{ old('konsentrasi') == 'Interfacing System' ? 'selected' : '' }}>Interfacing System</option>
                            <option value="Game & Multimedia" {{ old('konsentrasi') == 'Game & Multimedia' ? 'selected' : '' }}>Game & Multimedia</option>
                            <option value="Information Technology" {{ old('konsentrasi') == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                        </select>
                        @error('konsentrasi')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                     
                     <div class="form-group full-width">
                        <label for="gender" class="form-label">Jenis Kelamin</label>
                        <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Dosen Fields -->
                <div class="conditional-fields" id="dosen-fields">
                    <div class="form-group">
                        <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
                        <input type="text" name="nip" id="nip" class="form-control @error('nip') is-invalid @enderror" 
                               value="{{ old('nip') }}" placeholder="Contoh: 19850101...">
                        @error('nip')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nidn" class="form-label">NIDN</label>
                        <input type="text" name="nidn" id="nidn" class="form-control @error('nidn') is-invalid @enderror" 
                               value="{{ old('nidn') }}" placeholder="Contoh: 010101...">
                        @error('nidn')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="lectures" class="form-label">Bidang Keahlian / Mata Kuliah</label>
                        <textarea name="lectures" id="lectures" class="form-control @error('lectures') is-invalid @enderror" 
                                  rows="2" placeholder="Contoh: Database Management, Web Programming">{{ old('lectures') }}</textarea>
                        @error('lectures')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Education History -->
                    <div class="form-group full-width">
                        <label class="form-label">Riwayat Pendidikan</label>
                        <div id="education-container">
                            <!-- Education entries -->
                        </div>
                        <button type="button" class="add-education" id="add-education-btn">
                            + Tambah Pendidikan
                        </button>
                    </div>
                </div>

                <!-- Passwords -->
                <div class="form-group">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" 
                           required placeholder="Min. 8 karakter">
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" 
                           required placeholder="Ulangi password">
                </div>

                <div class="form-group full-width">
                    <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
                    <div class="auth-footer">
                        <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a></p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleMahasiswaBtn = document.getElementById('role-mahasiswa-btn');
    const roleDosenBtn = document.getElementById('role-dosen-btn');
    const selectedRoleInput = document.getElementById('selected-role');
    const mahasiswaFields = document.getElementById('mahasiswa-fields');
    const dosenFields = document.getElementById('dosen-fields');
    
    // Role switching
    roleMahasiswaBtn.addEventListener('click', function() {
        roleDosenBtn.classList.remove('active');
        roleMahasiswaBtn.classList.add('active');
        selectedRoleInput.value = 'mahasiswa';
        mahasiswaFields.classList.add('active');
        dosenFields.classList.remove('active');
        
        // Update required fields
        document.getElementById('nim').required = true;
        document.getElementById('nip').required = false;
    });
    
    roleDosenBtn.addEventListener('click', function() {
        roleMahasiswaBtn.classList.remove('active');
        roleDosenBtn.classList.add('active');
        selectedRoleInput.value = 'dosen';
        dosenFields.classList.add('active');
        mahasiswaFields.classList.remove('active');
        
        // Update required fields
        document.getElementById('nim').required = false;
        document.getElementById('nip').required = true;
    });
    
    // Photo preview
    const photoInput = document.getElementById('profile_photo');
    const photoLabel = document.getElementById('photo-label');
    const photoText = document.getElementById('photo-text');
    const photoPreview = document.getElementById('photo-preview');
    const previewImg = document.getElementById('preview-img');
    
    photoInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            const file = e.target.files[0];
            photoText.textContent = 'Ganti foto';
            photoLabel.classList.add('has-file');
            
            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                photoPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Education history management
    let educationCount = 0;
    const educationContainer = document.getElementById('education-container');
    const addEducationBtn = document.getElementById('add-education-btn');
    
    function addEducationEntry() {
        educationCount++;
        const entry = document.createElement('div');
        entry.className = 'education-entry';
        entry.style.marginTop = '1rem';
        entry.style.border = '1px solid #e5e7eb';
        entry.style.padding = '1rem';
        entry.style.borderRadius = '8px';

        entry.dataset.index = educationCount;
        entry.innerHTML = `
            <div style="display:flex; justify-content:space-between; margin-bottom:0.5rem;">
                <h4 style="font-size:0.9rem; font-weight:600;">Pendidikan #${educationCount}</h4>
                <button type="button" class="remove-education" style="color:red; background:none; border:none; cursor:pointer;">Hapus</button>
            </div>
            <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:1rem;">
                <div>
                    <select name="education[${educationCount}][degree_level]" class="form-control">
                        <option value="">Jenjang</option>
                        <option value="D3">D3</option>
                        <option value="S1">S1</option>
                        <option value="S2">S2</option>
                        <option value="S3">S3</option>
                    </select>
                </div>
                <div>
                    <input type="text" name="education[${educationCount}][major]" class="form-control" placeholder="Jurusan">
                </div>
                <div>
                    <input type="number" name="education[${educationCount}][graduation_year]" class="form-control" placeholder="Tahun Lulus">
                </div>
            </div>
            <div style="margin-top:0.5rem;">
                <input type="text" name="education[${educationCount}][university]" class="form-control" placeholder="Nama Universitas">
            </div>
        `;
        
        educationContainer.appendChild(entry);
        
        entry.querySelector('.remove-education').addEventListener('click', function() {
            entry.remove();
        });
    }
    
    addEducationBtn.addEventListener('click', addEducationEntry);
    
    if (selectedRoleInput.value === 'dosen') {
        addEducationEntry();
    }
});
</script>
@endsection
