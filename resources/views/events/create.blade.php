<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h1 class="font-display font-extrabold text-3xl text-cinema-dark tracking-tight">
                {{ __('Tambah Cinema Event Baru') }}
            </h1>
            <a href="{{ route('events.index') }}"
                class="group inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200 rounded-xl font-display font-bold text-xs text-slate-500 hover:text-cinema-dark hover:bg-slate-50 hover:border-slate-300 transition duration-200 shadow-sm/35">
                <svg class="h-3.5 w-3.5 text-gray-400 group-hover:text-cinema-dark transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xs sm:rounded-lg border border-gray-150 p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-cinema-red rounded-r-lg text-sm">
                        <div class="font-semibold mb-2">Mohon perbaiki kesalahan berikut:</div>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('events.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="title" value="Nama Film / Judul Event" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title"
                            :value="old('title')" required autofocus placeholder="Masukkan nama film..." />
                    </div>

                    <div>
                        <x-input-label for="description" value="Deskripsi Film (Opsional)" />
                        <textarea id="description" name="description" rows="3"
                            class="px-4 py-3 bg-cinema-surface border border-gray-200 rounded-2xl text-cinema-dark text-sm font-semibold placeholder:text-gray-400 focus:outline-none focus:border-cinema-red focus:ring-2 focus:ring-cinema-red/20 transition-all duration-200 block mt-1 w-full"
                            placeholder="Deskripsi singkat film, genre, durasi, dll...">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="show_time" value="Jadwal Tayang" />
                            <x-text-input id="show_time" class="block mt-1 w-full" type="datetime-local"
                                name="show_time" :value="old('show_time')" required />
                        </div>

                        <div>
                            <x-input-label for="ticket_price" value="Harga Tiket (Rupiah)" />
                            <x-text-input id="ticket_price" class="block mt-1 w-full" type="number" name="ticket_price"
                                :value="old('ticket_price')" required min="0" placeholder="Contoh: 35000" />
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="font-bold text-cinema-dark text-sm mb-4">Konfigurasi Kapasitas & Tata Letak Kursi
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="seat_rows" value="Jumlah Baris (A–Z)" />
                                <x-text-input id="seat_rows" class="block mt-1 w-full font-mono" type="number"
                                    name="seat_rows" :value="old('seat_rows', 10)" required min="1" max="26" />
                                <p class="text-xs text-gray-500 mt-1">Maksimal 26 baris (Baris A s.d Z).</p>
                            </div>

                            <div>
                                <x-input-label for="seat_columns" value="Jumlah Kolom (Angka)" />
                                <x-text-input id="seat_columns" class="block mt-1 w-full font-mono" type="number"
                                    name="seat_columns" :value="old('seat_columns', 10)" required min="1" max="30" />
                                <p class="text-xs text-gray-500 mt-1">Maksimal 30 kolom.</p>
                            </div>
                        </div>

                        <!-- Aisle Configuration -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <x-input-label for="aisle_columns" value="Gang Vertikal (Setelah Kolom Ke-)" />
                                <x-text-input id="aisle_columns" class="block mt-1 w-full font-mono" type="text"
                                    name="aisle_columns" :value="old('aisle_columns')" placeholder="Contoh: 3,7 (maks 3 gang)" />
                                <p class="text-xs text-gray-500 mt-1">Pisahkan dengan koma. Kolom-kolom setelah gang
                                    akan digeser untuk akses jalan.</p>
                            </div>

                            <div>
                                <x-input-label for="aisle_rows" value="Gang Horizontal (Setelah Baris Ke-)" />
                                <x-text-input id="aisle_rows" class="block mt-1 w-full font-mono" type="text"
                                    name="aisle_rows" :value="old('aisle_rows')" placeholder="Contoh: 4 (maks 3 gang)" />
                                <p class="text-xs text-gray-500 mt-1">Pisahkan dengan koma. Angka 4 berarti ada gang
                                    setelah baris ke-4 (Baris D).</p>
                            </div>
                        </div>

                        <!-- Live Preview Grid -->
                        <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-150">
                            <div class="flex items-center text-gray-700 text-sm font-semibold mb-2">
                                <svg class="h-5 w-5 mr-1.5 text-cinema-red" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <span>Preview Struktur Kursi & Gang</span>
                            </div>
                            <div class="text-xs text-gray-600 space-y-1">
                                <div>Total Kapasitas: <span id="preview-total-seats"
                                        class="font-bold text-cinema-dark text-sm">100</span> Kursi</div>
                                <div>Rentang Baris: <span id="preview-row-range"
                                        class="font-mono text-cinema-dark">Baris A s.d J</span></div>
                                <div>Rentang Kolom: <span id="preview-col-range" class="font-mono text-cinema-dark">1
                                        s.d 10</span></div>
                            </div>

                            <!-- Visual Mini Map -->
                            <div class="mt-4 flex flex-col items-center">
                                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-2">Peta
                                    Visual Kursi & Gang</span>
                                <div id="preview-visual-grid"
                                    class="p-4 bg-white border border-gray-250 rounded-2xl max-w-full overflow-x-auto shadow-xs flex flex-col gap-1 items-center justify-center">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end border-t border-gray-100 pt-6">
                        <a href="{{ route('events.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-xs hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-cinema-red border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Simpan Event
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <x-footer-credit />

    <!-- Live Preview Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rowsInput = document.getElementById('seat_rows');
            const colsInput = document.getElementById('seat_columns');
            const aisleColsInput = document.getElementById('aisle_columns');
            const aisleRowsInput = document.getElementById('aisle_rows');

            const previewTotal = document.getElementById('preview-total-seats');
            const previewRow = document.getElementById('preview-row-range');
            const previewCol = document.getElementById('preview-col-range');
            const visualGrid = document.getElementById('preview-visual-grid');

            function updatePreview() {
                const rows = parseInt(rowsInput.value) || 0;
                const cols = parseInt(colsInput.value) || 0;

                // Parse aisles
                const aisleCols = (colsInput.value && aisleColsInput.value) ?
                    aisleColsInput.value.split(',')
                    .map(x => parseInt(x.trim()))
                    .filter(x => !isNaN(x) && x > 0 && x < cols)
                    .slice(0, 3) :
                    [];
                const aisleRows = (rowsInput.value && aisleRowsInput.value) ?
                    aisleRowsInput.value.split(',')
                    .map(x => parseInt(x.trim()))
                    .filter(x => !isNaN(x) && x > 0 && x < rows)
                    .slice(0, 3) :
                    [];

                // Total seats
                previewTotal.textContent = rows * cols;

                // Rows letter range
                if (rows > 0 && rows <= 26) {
                    const lastLetter = String.fromCharCode(64 + rows);
                    previewRow.textContent = `Baris A s.d ${lastLetter}`;
                } else {
                    previewRow.textContent = '-';
                }

                // Cols range
                if (cols > 0) {
                    previewCol.textContent = `1 s.d ${cols}`;
                } else {
                    previewCol.textContent = '-';
                }

                // Render visual grid
                visualGrid.innerHTML = '';
                if (rows <= 0 || cols <= 0) return;

                for (let r = 1; r <= rows; r++) {
                    // Check if horizontal aisle is after this row index
                    if (r > 1 && aisleRows.includes(r - 1)) {
                        // Render horizontal aisle
                        const aisleRowDiv = document.createElement('div');
                        aisleRowDiv.className =
                            'w-full flex items-center justify-center py-0.5 bg-slate-100 border-y border-dashed border-slate-200 text-[8px] font-bold text-slate-400 select-none rounded';
                        aisleRowDiv.textContent = 'GANG JALAN';
                        visualGrid.appendChild(aisleRowDiv);
                    }

                    const rowDiv = document.createElement('div');
                    rowDiv.className = 'flex items-center gap-1';

                    for (let c = 1; c <= cols; c++) {
                        // Check if vertical aisle is after this column index
                        if (c > 1 && aisleCols.includes(c - 1)) {
                            // Render vertical aisle
                            const aisleColDiv = document.createElement('div');
                            aisleColDiv.className =
                                'w-4 h-4 flex items-center justify-center bg-slate-100 border-x border-dashed border-slate-200 text-[6px] font-bold text-slate-400 select-none rounded';
                            aisleColDiv.textContent = 'G';
                            rowDiv.appendChild(aisleColDiv);
                        }

                        const seatDot = document.createElement('div');
                        seatDot.className =
                            'w-3.5 h-3.5 bg-slate-200 rounded-md border border-slate-300 flex items-center justify-center text-[7px] font-mono text-slate-400 font-bold select-none';
                        seatDot.textContent = String.fromCharCode(64 + r) + c;
                        rowDiv.appendChild(seatDot);
                    }
                    visualGrid.appendChild(rowDiv);
                }
            }

            rowsInput.addEventListener('input', updatePreview);
            colsInput.addEventListener('input', updatePreview);
            aisleColsInput.addEventListener('input', updatePreview);
            aisleRowsInput.addEventListener('input', updatePreview);

            updatePreview(); // Initial call
        });
    </script>
</x-app-layout>
