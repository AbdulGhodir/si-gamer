
@extends('layouts.customer')

@section('title', 'SI Gamer - Booking')

@section('content')
<div class="flex flex-col gap-4 max-w-6xl mx-auto">

    <div class="flex flex-col gap-2">
        <a href="{{ route('customer.dashboard') }}"
           class="inline-flex items-center gap-2 text-xs font-semibold text-[#8B7EA1] hover:text-white transition-colors w-fit">
            <i class="ph ph-arrow-left text-base"></i>
            <span>Kembali ke Katalog</span>
        </a>

        <h1 class="text-2xl font-extrabold text-white tracking-wide mt-1">
            Booking Jadwal
        </h1>

        @if ($errors->any())
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
    </div>

    <form action="{{ route('customer.booking.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        @csrf
        <div class="lg:col-span-2 bg-[#130B29] border border-[#2D2442] rounded-2xl p-6 md:p-8 flex flex-col gap-6 shadow-xl">
            <div class="flex flex-col gap-2">
                <label for="select-unit" class="text-xs font-semibold text-white tracking-wide">
                    Pilih Unit
                </label>

                <div class="relative">
                    <select id="select-unit"
                            name="device_id"
                            onchange="updateSummary()"
                            class="w-full bg-[#161124] border border-[#2D2442] text-white rounded-xl px-4 py-3.5 text-sm appearance-none focus:outline-none focus:border-purple-500 cursor-pointer pr-10">
                        @foreach($allDevices as $dev)
                            <option value="{{ $dev->id }}"
                                    data-nama="{{ $dev->nama_device }}"
                                    data-harga="{{ $dev->harga_per_jam }}"
                                    {{ $selectedUnit && $selectedUnit->nama_device === $dev->nama_device ? 'selected' : '' }}>
                                {{ $dev->nama_device }} (Rp {{ number_format($dev->harga_per_jam, 0, ',', '.') }}/jam)
                            </option>
                        @endforeach

                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#8B7EA1]">
                        <i class="ph ph-caret-down text-base"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div class="flex flex-col gap-2">
                    <label for="input-tanggal" class="text-xs font-semibold text-white tracking-wide">
                        Tanggal
                    </label>

                    <input type="date"
                           name="tanggal"
                           id="input-tanggal"
                           min="{{ date('Y-m-d') }}"
                           value="{{ date('Y-m-d') }}"
                           class="w-full bg-[#161124] border border-[#2D2442] text-white rounded-xl px-4 py-3.5 text-sm focus:outline-none focus:border-purple-500 cursor-pointer [&::-webkit-calendar-picker-indicator]:invert">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="input-jam" class="text-xs font-semibold text-white tracking-wide">
                        Jam Mulai
                    </label>

                    <div class="relative">
                        <select id="input-jam"
                                name="jam"
                                class="w-full bg-[#161124] border border-[#2D2442] text-white rounded-xl px-4 py-3.5 text-sm appearance-none focus:outline-none focus:border-purple-500 cursor-pointer pr-10">
                            @for ($h = 0; $h < 24; $h++)
                                @php $jamStr = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00'; @endphp
                                <option value="{{ $jamStr }}" data-hour="{{ $h }}">
                                    {{ $jamStr }}
                                </option>
                            @endfor
                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#8B7EA1]">
                            <i class="ph ph-caret-down text-base"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div class="flex flex-col gap-2">
                    <label for="select-durasi" class="text-xs font-semibold text-white tracking-wide">
                        Durasi
                    </label>

                    <div class="relative">
                        <select id="select-durasi"
                                name="durasi"
                                onchange="updateSummary()"
                                class="w-full bg-[#161124] border border-[#2D2442] text-white rounded-xl px-4 py-3.5 text-sm appearance-none focus:outline-none focus:border-purple-500 cursor-pointer pr-10">
                            <option value="1">1 Jam</option>
                            <option value="2">2 Jam</option>
                            <option value="3">3 Jam</option>
                            <option value="4">4 Jam</option>
                            <option value="5">5 Jam</option>
                        </select>

                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#8B7EA1]">
                            <i class="ph ph-caret-down text-base"></i>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <label class="text-xs font-semibold text-white tracking-wide">
                        Status Membership
                    </label>

                    <div class="w-full bg-[#161124] border border-[#2D2442] rounded-xl px-4 py-3.5 text-sm flex items-center gap-2">
                        @if($isMember)
                            <i class="ph-fill ph-crown text-purple-400"></i>
                            <span class="text-emerald-400 font-semibold">Member Aktif</span>
                        @else
                            <i class="ph ph-user text-gray-500"></i>
                            <span class="text-gray-400">Non-Member</span>
                        @endif
                    </div>
                </div>

            </div>

            <div class="bg-[#161124] border border-[#2D2442] rounded-xl overflow-hidden">
                <button type="button"
                        onclick="toggleBookedList()"
                        class="w-full p-4 flex items-center justify-between gap-2 text-left hover:bg-[#1D1630] transition-colors cursor-pointer">
                    <div class="flex items-center gap-2 text-xs font-semibold text-white tracking-wide">
                        <i class="ph-fill ph-clock text-red-400 text-base"></i>
                        <span>Jam Sudah Dibooking</span>
                        <span id="booked-count" class="px-2 py-0.5 rounded-full bg-red-500/15 border border-red-500/30 text-red-300 text-[11px] font-bold">
                            0 Jadwal
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span id="booked-date-label" class="text-[11px] font-semibold text-[#8B7EA1] bg-[#130B29] border border-[#2D2442] px-2.5 py-1 rounded-lg">
                            -
                        </span>
                        <i id="booked-caret" class="ph ph-caret-down text-base text-[#8B7EA1] transition-transform duration-200"></i>
                    </div>
                </button>

                <div id="booked-list-panel" class="hidden border-t border-[#2D2442] p-4">
                    <div class="flex flex-col gap-3">
                        <div id="list-booked" class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 max-h-40 overflow-y-auto pr-1">
                            
                        </div>

                        <p class="text-[11px] text-[#8B7EA1]">
                            Silakan pilih jam mulai dan durasi di luar rentang waktu di atas.
                        </p>
                    </div>
                </div>
            </div>

            @if($isMember)
                <div class="flex items-center gap-3 bg-purple-950/30 border border-purple-500/30 text-purple-300 rounded-xl p-4 text-xs font-semibold mt-2">
                    <i class="ph-fill ph-tag text-lg shrink-0"></i>
                    <span>Diskon membership 5% otomatis diterapkan pada booking ini.</span>
                </div>
            @endif

        </div>

        <div class="bg-[#130B29] border border-[#2D2442] rounded-2xl p-6 md:p-8 flex flex-col justify-between shadow-xl">

            <div>
                <h3 class="text-xl font-bold text-white tracking-wide mb-6">
                    Ringkasan Pesanan
                </h3>

                <div class="flex flex-col gap-4 text-sm">

                    <div class="flex justify-between items-center gap-4">
                        <span class="text-[#8B7EA1]">Unit</span>
                        <span id="summary-unit" class="font-bold text-white text-right">
                            {{ $selectedUnit?->nama_device ?? '' }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-[#8B7EA1]">Durasi</span>
                        <span id="summary-durasi" class="font-bold text-white">1 Jam</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-[#8B7EA1]">Tarif</span>
                        <span id="summary-tarif" class="font-bold text-white">Rp 25.000 / jam</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-[#8B7EA1]">Subtotal</span>
                        <span id="summary-subtotal" class="font-bold text-white">Rp 25.000</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-[#8B7EA1]">Diskon Member (5%)</span>
                        <span id="summary-diskon" class="font-bold text-emerald-400">
                            Rp 0
                        </span>
                    </div>

                </div>

                <div class="border-t border-[#2D2442] my-6"></div>

                <div class="flex justify-between items-baseline gap-3 mb-6">
                    <span class="text-base font-bold text-white">Total</span>
                    <span id="summary-total" class="text-2xl font-black text-purple-400">
                        Rp 25.000
                    </span>
                </div>
            </div>

            <div>
                <button type="submit" class="w-full py-3.5 bg-purple-600 hover:bg-purple-500 hover:scale-105 text-white font-bold rounded-xl transition-all text-sm shadow-lg shadow-purple-600/20 flex items-center justify-center gap-2 cursor-pointer text-center">
                    <span>Bayar dengan QRIS</span>
                </button>

                <p class="text-xs text-[#8B7EA1] text-center mt-3 font-medium">
                    Diskon membership dihitung otomatis berdasarkan status akun.
                </p>
            </div>
        </div>
    </form>
</div>

<script>
    const isMember = @json($isMember);
    const discountRate = isMember ? 0.05 : 0;

    function formatRupiah(number) {
        return 'Rp ' + number.toLocaleString('id-ID');
    }

    function updateSummary() {
        const unitSelect = document.getElementById('select-unit');
        const durasiSelect = document.getElementById('select-durasi');

        const selectedOption = unitSelect.options[unitSelect.selectedIndex];
        const unitName = selectedOption.dataset.nama;
        const hargaPerJam = parseInt(selectedOption.dataset.harga) || 0;
        const durasi = parseInt(durasiSelect.value) || 1;

        const subtotal = hargaPerJam * durasi;
        const diskon = Math.round(subtotal * discountRate);
        const total = subtotal - diskon;

        document.getElementById('summary-unit').textContent = unitName;
        document.getElementById('summary-durasi').textContent = durasi + ' Jam';
        document.getElementById('summary-tarif').textContent =
            formatRupiah(hargaPerJam) + ' / jam';

        document.getElementById('summary-subtotal').textContent =
            formatRupiah(subtotal);

        document.getElementById('summary-diskon').textContent =
            formatRupiah(diskon);

        document.getElementById('summary-total').textContent =
            formatRupiah(total);
    }

    document.addEventListener('DOMContentLoaded', updateSummary);

    function toggleBookedList() {
        const panel = document.getElementById('booked-list-panel');
        const caret = document.getElementById('booked-caret');

        panel.classList.toggle('hidden');
        caret.classList.toggle('rotate-180');
    }

    const bookingActive = @json($bookingActive);
    
    function formatJam(dateObj, isDayEnd = false) {
        if (isDayEnd) return '24:00';
        const h = String(dateObj.getHours()).padStart(2, '0');
        const m = String(dateObj.getMinutes()).padStart(2, '0');
        return `${h}:${m}`;
    }

    function renderBookedSlots() {
        const deviceId = parseInt(document.getElementById('select-unit').value);
        const tanggal  = document.getElementById('input-tanggal').value;
        const countEl = document.getElementById('booked-count');
        const dateEl  = document.getElementById('booked-date-label');
        const gridEl  = document.getElementById('list-booked');
        if (!tanggal || !deviceId) return;

        const dayStart = new Date(`${tanggal}T00:00:00`);
        const dayEnd   = new Date(dayStart);
        dayEnd.setDate(dayEnd.getDate() + 1);

        dateEl.textContent = dayStart.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
        });

        const filtered = bookingActive
            .filter(b => {
                if (parseInt(b.id_device) !== deviceId) return false;
                const bStart = new Date(b.waktu_mulai.replace(' ', 'T'));
                const bEnd   = new Date(b.waktu_selesai.replace(' ', 'T'));
                return bStart < dayEnd && bEnd > dayStart;
            })
            .sort((a, b) => new Date(a.waktu_mulai.replace(' ', 'T')) - new Date(b.waktu_mulai.replace(' ', 'T')));
        
        countEl.textContent = `${filtered.length} Jadwal`;
        
        if (filtered.length === 0) {
            gridEl.innerHTML = `
                <div class="sm:col-span-3 text-xs text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 rounded-lg px-3 py-2.5">
                    Belum ada jadwal yang dibooking pada tanggal ini.
                </div>
            `;
            return;
        }

        gridEl.innerHTML = filtered.map(b => {
            const bStart = new Date(b.waktu_mulai.replace(' ', 'T'));
            const bEnd   = new Date(b.waktu_selesai.replace(' ', 'T'));

            const displayStart = bStart < dayStart ? dayStart : bStart;
            const displayEnd   = bEnd > dayEnd ? dayEnd : bEnd;
            const durasiJam    = Math.round((displayEnd - displayStart) / (1000 * 60 * 60));
            const startText = formatJam(displayStart);
            const endText   = formatJam(displayEnd, displayEnd.getTime() === dayEnd.getTime());
            return `
                <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg bg-red-500/10 border border-red-500/30 text-red-300 text-xs font-semibold">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0"></span>
                        <span>${startText} - ${endText}</span>
                    </div>
                    <span class="text-red-400/70 font-normal text-[11px] shrink-0">${durasiJam} Jam</span>
                </div>
            `;
        }).join('');
    }
    document.getElementById('select-unit').addEventListener('change', renderBookedSlots);
    document.getElementById('input-tanggal').addEventListener('change', renderBookedSlots);
    document.addEventListener('DOMContentLoaded', () => {
        updateSummary();
        renderBookedSlots();
    });
    
</script>
@endsection
