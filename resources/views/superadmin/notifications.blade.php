<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Notifikasi</h2>
    </x-slot>

    <div class="p-6 space-y-3">
        @forelse ($notifications as $notif)
            <div class="p-4 rounded border {{ $notif->read_at ? 'bg-gray-100' : 'bg-yellow-100' }}">
                <div>{{ $notif->data['message'] }}</div>
                <small>{{ $notif->created_at->diffForHumans() }}</small>
            </div>
        @empty
            <p>Belum ada notifikasi</p>
        @endforelse
    </div>
</x-app-layout>
