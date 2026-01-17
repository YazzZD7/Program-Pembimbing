@extends('layouts.app')

@section('title', 'Profil Dosen')

@push('css')
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .form-checkbox {
            border-radius: 0.25rem;
            border-color: #d1d5db;
        }
    </style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between pb-4 border-b border-gray-200">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Profil Saya</h1>
            <p class="text-gray-500 mt-1">Kelola data diri, keahlian, dan riwayat pendidikan</p>
        </div>
        <div class="text-right">
             <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                dosen pembimbing
             </span>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan pada input anda</h3>
                <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <form action="{{ route('dosen.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8">
                <!-- Section: Profile Photo & Basic Info -->
                <div class="flex flex-col md:flex-row items-start gap-8 mb-10">
                    <div class="flex-shrink-0 relative group self-center md:self-start">
                        <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-gray-100 shadow-inner">
                            <img src="{{ auth()->user()->profile_photo_url }}" 
                                 id="photo_preview"
                                 alt="{{ auth()->user()->name }}" 
                                 class="w-full h-full object-cover">
                        </div>
                        <label for="profile_photo" class="absolute bottom-1 right-1 bg-white text-gray-700 p-2 rounded-full shadow-md cursor-pointer border border-gray-200 hover:bg-gray-50 transition-colors" title="Ubah Foto">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </label>
                        <input type="file" id="profile_photo" name="profile_photo" class="hidden" accept="image/*" onchange="previewImage(this)">
                    </div>
                    
                    <div class="flex-grow space-y-5 w-full">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow bg-gray-50 focus:bg-white" required>
                            </div>
                            
                            <!-- Email -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow bg-gray-50 focus:bg-white" required>
                            </div>

                             <!-- NIP (Readonly) -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-500 mb-1">NIP</label>
                                <input type="text" value="{{ $lecturer->nip }}" class="w-full px-4 py-2 border border-gray-200 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed" readonly>
                            </div>

                            <!-- NIDN -->
                            <div class="col-span-2 md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-1">NIDN</label>
                                <input type="text" name="nidn" value="{{ old('nidn', $lecturer->nidn) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 my-8"></div>

                <!-- Section: Management & Expertise -->
                <div class="mb-10">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        Manajemen & Keahlian
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Quota -->
                        <div>
                             <label class="block text-sm font-medium text-gray-700 mb-1">Kuota Bimbingan</label>
                             <div class="flex items-center space-x-3">
                                <input type="number" name="quota" value="{{ old('quota', $lecturer->quota) }}" min="0" class="w-full md:w-32 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow">
                                <span class="text-sm text-gray-500">Mahasiswa</span>
                             </div>
                             <p class="text-xs text-gray-400 mt-1">Batas maksimal mahasiswa bimbingan aktif.</p>
                        </div>

                        <!-- Expertise -->
                         <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bidang Keahlian / Mata Kuliah</label>
                            <textarea name="lectures" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow" placeholder="Contoh: Database, AI, System Design">{{ old('lectures', $lecturer->lectures) }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Pisahkan setiap keahlian dengan koma.</p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 my-8"></div>

                <!-- Section: Education History -->
                <div class="mb-10">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                            </svg>
                            Riwayat Pendidikan
                        </h3>
                        <button type="button" onclick="addEducation()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-full shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none transition-colors">
                            + Tambah
                        </button>
                    </div>

                    <div id="education-container" class="space-y-4">
                        @foreach($lecturer->educationHistories as $index => $history)
                        <div class="education-entry bg-gray-50 rounded-xl p-5 border border-gray-200 relative group transition-all hover:border-gray-300">
                             <button type="button" onclick="removeEducation(this)" class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition-colors p-1" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Jenjang</label>
                                    <select name="education[{{ $index }}][degree_level]" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm bg-white">
                                        @foreach(['D3', 'S1', 'S2', 'S3', 'Profesor'] as $level)
                                            <option value="{{ $level }}" {{ $history->degree_level == $level ? 'selected' : '' }}>{{ $level }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tahun Lulus</label>
                                    <input type="number" name="education[{{ $index }}][graduation_year]" value="{{ $history->graduation_year }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-900">
                                </div>
                                <div class="md:col-span-6">
                                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Universitas</label>
                                    <input type="text" name="education[{{ $index }}][university]" value="{{ $history->university }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-900">
                                </div>
                                <div class="md:col-span-12">
                                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Jurusan / Prodi</label>
                                    <input type="text" name="education[{{ $index }}][major]" value="{{ $history->major }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-900">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    @if($lecturer->educationHistories->isEmpty())
                        <div id="no-education" class="text-center py-8 text-gray-400 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                            <p class="text-sm">Belum ada riwayat pendidikan yang ditambahkan.</p>
                        </div>
                    @endif
                </div>

                <div class="border-t border-gray-100 my-8"></div>

                <!-- Section: Security -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        Keamanan Akun
                    </h3>
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru <span class="text-gray-400 font-normal">(Opsional)</span></label>
                                <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow" placeholder="Minimal 8 karakter">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow" placeholder="Ulangi password baru">
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-3 flex items-center">
                            <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Biarkan kosong jika tidak ingin mengubah password.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="bg-gray-50 px-8 py-5 border-t border-gray-100 flex items-center justify-end">
                <button type="submit" class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>

<template id="education-template">
    <div class="education-entry bg-gray-50 rounded-xl p-5 border border-gray-200 relative group mt-4 transition-all hover:border-gray-300">
        <button type="button" onclick="removeEducation(this)" class="absolute top-3 right-3 text-gray-400 hover:text-red-500 transition-colors p-1" title="Hapus">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Jenjang</label>
                <select name="education[INDEX][degree_level]" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm bg-white">
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                    <option value="Profesor">Profesor</option>
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Tahun Lulus</label>
                <input type="number" name="education[INDEX][graduation_year]" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-900">
            </div>
            <div class="md:col-span-6">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Universitas</label>
                <input type="text" name="education[INDEX][university]" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-900">
            </div>
            <div class="md:col-span-12">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Jurusan / Prodi</label>
                <input type="text" name="education[INDEX][major]" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-900">
            </div>
        </div>
    </div>
</template>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photo_preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    let educationCount = {{ $lecturer->educationHistories->count() }};

    function addEducation() {
        const container = document.getElementById('education-container');
        const template = document.getElementById('education-template');
        const noEduMessage = document.getElementById('no-education');

        if(noEduMessage) noEduMessage.remove();

        const index = Date.now();
        
        let html = template.innerHTML.replace(/INDEX/g, index);
        container.insertAdjacentHTML('beforeend', html);
        educationCount++;
    }

    function removeEducation(button) {
        button.closest('.education-entry').remove();
    }
</script>
@endsection
