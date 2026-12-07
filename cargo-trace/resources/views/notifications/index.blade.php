@extends('layouts.app')

@section('title', 'Notifikasi — CargoTrace')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Notifikasi Saya</h1>
            <p class="text-sm text-slate-500">Pemberitahuan otomatis status permintaan, pelacakan, dan gangguan pengiriman.</p>
        </div>

        <form action="{{ route('notifications.mark-all-read') }}" method="POST">
            @csrf
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded">
                Tandai Semua Dibaca
            </button>
        </form>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $notif)
            <div class="p-4 rounded-lg border {{ $notif->is_read ? 'bg-white border-slate-200' : 'bg-sky-50 border-sky-300' }} shadow-sm flex justify-between items-start gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        @if(!$notif->is_read)
                            <span class="w-2 h-2 rounded-full bg-sky-600"></span>
                        @endif
                        <h3 class="font-bold text-sm text-slate-900">{{ $notif->title }}</h3>
                        <span class="text-xs text-slate-400">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-slate-600 mt-1">{{ $notif->message }}</p>
                    @if($notif->shipment)
                        <a href="{{ route('shipments.show', $notif->shipment) }}" class="inline-block mt-2 text-xs font-semibold text-sky-700 hover:underline">
                            Lihat Shipment {{ $notif->shipment->shipment_number }} &rarr;
                        </a>
                    @endif
                </div>

                @if(!$notif->is_read)
                    <form action="{{ route('notifications.mark-read', $notif) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-xs text-slate-500 hover:text-slate-900 underline">
                            Tandai dibaca
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="bg-white p-8 rounded-lg border border-slate-200 text-center text-sm text-slate-500">
                Belum ada notifikasi.
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $notifications->links() }}</div>
</div>
@endsection
