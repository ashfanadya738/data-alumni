<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        <p class="mb-2">Kami telah mengirimkan kode OTP ke email: <strong>{{ session('verify_email') ?? session('email') ?? old('email') }}</strong></p>
        <p>Silakan cek inbox atau folder spam Anda.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 font-medium text-sm text-red-600">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 font-medium text-sm text-red-600">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('verify.email') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" 
                :value="session('verify_email') ?? session('email') ?? old('email')" required autofocus readonly />
        </div>

        <div class="mt-4">
            <x-input-label for="otp" :value="__('Kode OTP (6 digit)')" />
            <x-text-input id="otp" class="block mt-1 w-full" type="text" name="otp" 
                placeholder="Contoh: 123456" required maxlength="6" />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Verifikasi Email') }}
            </x-primary-button>
        </div>
    </form>

    <div class="text-center mt-4">
        <p class="text-sm text-gray-600">
            Tidak menerima kode? 
            <form method="POST" action="{{ route('verify.resend') }}" class="inline">
                @csrf
                <input type="hidden" name="email" value="{{ session('verify_email') ?? session('email') }}">
                <button type="submit" class="text-blue-600 hover:underline">
                    Kirim ulang
                </button>
            </form>
        </p>
    </div>
</x-guest-layout>