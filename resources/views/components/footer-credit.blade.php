@php
    $developers = [
        config('cinema.developer.lead.name', 'CIPUT'),
        // 'Nama Anggota 2', // Hapus tanda '//' di depan jika ingin menambah nama developer lain
    ];
@endphp

<div class="border-t border-gray-100 pt-5 mt-6 text-center space-y-2 no-print">
    <div class="text-[10px] text-gray-400 font-extrabold uppercase tracking-widest">
        Cinema Guest Pass System
    </div>
    <div class="flex flex-wrap items-center justify-center gap-x-1.5 gap-y-1 text-[10px] text-gray-400 font-bold uppercase tracking-wide">
        <span>Developed by</span>
        @foreach ($developers as $dev)
            <span class="text-cinema-red">{{ $dev }}</span>
            @if (!$loop->last)
                <span>&amp;</span>
            @endif
        @endforeach
    </div>
</div>