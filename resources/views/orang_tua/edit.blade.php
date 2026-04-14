@extends('layouts.app')

@section('title', 'Edit Data Orang Tua')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Edit Data Orang Tua</h1>
                    <p class="text-gray-600 mt-1">Perbarui data orang tua / wali siswa</p>
                </div>
                <a href="{{ route('orang_tua.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-8 animate-fade-in">
                <div class="bg-red-50 border border-red-200 rounded-xl p-5">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-red-800 font-semibold text-lg mb-2">Terdapat Kesalahan</h3>
                            <ul class="text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="flex items-start">
                                        <i class="fas fa-circle text-xs mt-1 mr-2"></i>
                                        <span>{{ $error }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-8 animate-fade-in">
                <div class="bg-green-50 border border-green-200 rounded-xl p-5">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                        <span class="text-green-800 font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form Container -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
           <form action="{{ route('orang_tua.update', $orangTua) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Note -->
                <div class="bg-blue-50 border-b border-blue-200 p-5">
                    <div class="flex">
                        <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                        <div>
                            <p class="text-blue-800">
                                <strong>Catatan:</strong> Data orang tua dapat diperbarui kapan saja sesuai dengan data terbaru.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Data Ayah -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-male text-blue-600"></i>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Data Ayah</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Nama Ayah -->
                        <div>
                            <label for="nama_ayah" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Ayah <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input type="text" 
                                       id="nama_ayah"
                                       name="nama_ayah" 
                                       value="{{ old('nama_ayah', $orangTua->nama_ayah) }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                       placeholder="Masukkan nama lengkap ayah">
                            </div>
                            @error('nama_ayah')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pekerjaan Ayah -->
                        <div>
                            <label for="pekerjaan_ayah" class="block text-sm font-medium text-gray-700 mb-2">
                                Pekerjaan Ayah <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-briefcase text-gray-400"></i>
                                </div>
                                <input type="text" 
                                       id="pekerjaan_ayah"
                                       name="pekerjaan_ayah" 
                                       value="{{ old('pekerjaan_ayah', $orangTua->pekerjaan_ayah) }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                       placeholder="Wiraswasta, PNS, Guru, dll">
                            </div>
                            @error('pekerjaan_ayah')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nomor HP Ayah -->
                        <div>
                            <label for="no_hp_ayah" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor HP Ayah <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-phone text-gray-400"></i>
                                </div>
                                <input type="text" 
                                       id="no_hp_ayah"
                                       name="no_hp_ayah" 
                                       value="{{ old('no_hp_ayah', $orangTua->no_hp_ayah) }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                       placeholder="081234567890">
                            </div>
                            @error('no_hp_ayah')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Data Ibu -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-female text-green-600"></i>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Data Ibu</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Nama Ibu -->
                        <div>
                            <label for="nama_ibu" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Ibu <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input type="text" 
                                       id="nama_ibu"
                                       name="nama_ibu" 
                                       value="{{ old('nama_ibu', $orangTua->nama_ibu) }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-200"
                                       placeholder="Masukkan nama lengkap ibu">
                            </div>
                            @error('nama_ibu')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pekerjaan Ibu -->
                        <div>
                            <label for="pekerjaan_ibu" class="block text-sm font-medium text-gray-700 mb-2">
                                Pekerjaan Ibu <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-briefcase text-gray-400"></i>
                                </div>
                                <input type="text" 
                                       id="pekerjaan_ibu"
                                       name="pekerjaan_ibu" 
                                       value="{{ old('pekerjaan_ibu', $orangTua->pekerjaan_ibu) }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-200"
                                       placeholder="Ibu Rumah Tangga, PNS, dll">
                            </div>
                            @error('pekerjaan_ibu')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nomor HP Ibu -->
                        <div>
                            <label for="no_hp_ibu" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor HP Ibu <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-phone text-gray-400"></i>
                                </div>
                                <input type="text" 
                                       id="no_hp_ibu"
                                       name="no_hp_ibu" 
                                       value="{{ old('no_hp_ibu', $orangTua->no_hp_ibu) }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-200"
                                       placeholder="081234567890">
                            </div>
                            @error('no_hp_ibu')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Data Wali (Opsional) -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-user-friends text-yellow-600"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">Data Wali</h2>
                            <p class="text-gray-500 text-sm mt-1">Diisi jika siswa memiliki wali selain orang tua kandung</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Nama Wali -->
                        <div>
                            <label for="nama_wali" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Wali
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input type="text" 
                                       id="nama_wali"
                                       name="nama_wali" 
                                       value="{{ old('nama_wali', $orangTua->nama_wali) }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition duration-200"
                                       placeholder="Masukkan nama lengkap wali">
                            </div>
                            @error('nama_wali')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Hubungan Wali -->
                        <div>
                            <label for="hubungan_wali" class="block text-sm font-medium text-gray-700 mb-2">
                                Hubungan dengan Wali
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-handshake text-gray-400"></i>
                                </div>
                                <input type="text" 
                                       id="hubungan_wali"
                                       name="hubungan_wali" 
                                       value="{{ old('hubungan_wali', $orangTua->hubungan_wali) }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition duration-200"
                                       placeholder="Paman, Bibi, Kakek, Nenek, dll">
                            </div>
                            @error('hubungan_wali')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nomor HP Wali -->
                        <div>
                            <label for="no_hp_wali" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor HP Wali
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-phone text-gray-400"></i>
                                </div>
                                <input type="text" 
                                       id="no_hp_wali"
                                       name="no_hp_wali" 
                                       value="{{ old('no_hp_wali', $orangTua->no_hp_wali) }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition duration-200"
                                       placeholder="081234567890">
                            </div>
                            @error('no_hp_wali')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Alamat -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-home text-indigo-600"></i>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-800">Alamat</h2>
                    </div>

                    <div>
                        <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea id="alamat"
                                  name="alamat" 
                                  rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                                  placeholder="Masukkan alamat lengkap tempat tinggal orang tua/wali">{{ old('alamat', $orangTua->alamat) }}</textarea>
                        @error('alamat')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="p-6 bg-gray-50">
                    <div class="flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-3">
                        <a href="{{ route('orang_tua.index') }}" 
                           class="px-6 py-3 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200 font-medium flex items-center justify-center">
                            <i class="fas fa-times mr-2"></i>
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 transition duration-200 font-medium shadow-sm hover:shadow-md flex items-center justify-center">
                            <i class="fas fa-save mr-2"></i>
                            Update Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Animasi untuk form elements
    $('input, textarea, select').on('focus', function() {
        $(this).parent().addClass('ring-2 ring-opacity-20');
        if ($(this).hasClass('border-blue-500')) {
            $(this).parent().addClass('ring-blue-200');
        } else if ($(this).hasClass('border-green-500')) {
            $(this).parent().addClass('ring-green-200');
        } else if ($(this).hasClass('border-yellow-500')) {
            $(this).parent().addClass('ring-yellow-200');
        } else {
            $(this).parent().addClass('ring-indigo-200');
        }
    }).on('blur', function() {
        $(this).parent().removeClass('ring-2 ring-opacity-20 ring-blue-200 ring-green-200 ring-yellow-200 ring-indigo-200');
    });

    // Phone number formatting
    $('#no_hp_ayah, #no_hp_ibu, #no_hp_wali').on('input', function() {
        let value = $(this).val().replace(/[^\d]/g, '');
        if (value.length > 0 && !value.startsWith('0')) {
            value = '0' + value;
        }
        $(this).val(value);
    });

    // Form validation sebelum submit
    $('#orangTuaForm').on('submit', function(e) {
        const requiredFields = $(this).find('[required]');
        let isValid = true;
        
        requiredFields.each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('border-red-500');
                $(this).removeClass('border-gray-300');
                isValid = false;
            } else {
                $(this).removeClass('border-red-500');
                $(this).addClass('border-gray-300');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: $('.border-red-500').first().offset().top - 100
            }, 500);
        }
    });

    // Reset validation on input
    $('input, textarea').on('input', function() {
        if ($(this).hasClass('border-red-500')) {
            $(this).removeClass('border-red-500');
            $(this).addClass('border-gray-300');
        }
    });
});
</script>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fadeIn 0.3s ease-out;
}

input:focus, textarea:focus, select:focus {
    outline: none;
}

.transition {
    transition: all 0.2s ease-in-out;
}

/* Custom focus styles */
.border-blue-500:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.border-green-500:focus {
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
}

.border-yellow-500:focus {
    box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.1);
}

.border-indigo-500:focus {
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}
</style>
@endpush
@endsection