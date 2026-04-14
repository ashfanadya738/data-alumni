<aside class="w-64 bg-white shadow-lg">
    <div class="p-4 font-bold text-xl border-b">
        Alumni App
    </div>

    <nav class="p-4 space-y-2">
        <a href="{{ route('dashboard') }}"
           class="block px-3 py-2 rounded hover:bg-gray-200">
            Dashboard
        </a>

        <a href="{{ route('sekolah.index') }}"
           class="block px-3 py-2 rounded hover:bg-gray-200">
            Sekolah
        </a>

        <a href="{{ route('pengguna.index') }}"
           class="block px-3 py-2 rounded hover:bg-gray-200">
            Pengguna
        </a>

        <a href="{{ route('permohonan_sekolah.index') }}"
           class="block px-3 py-2 rounded hover:bg-gray-200">
            PermohonanSekolah
        </a>

    </nav>
</aside>
