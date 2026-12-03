@extends('layouts.staff')

@section('title', 'Dashboard Staff - SI-GAMER')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h2 class="text-2xl font-bold text-white tracking-tight">Operasional hari ini</h2>
        <p class="text-xs text-slate-400 mt-1">Ringkasan aktivitas dan jadwal booking mendatang.</p>
    </div>

    <button type="button"
            onclick="openCheckinModal()"
            class="inline-flex items-center justify-center gap-2 bg-purple-600 hover:bg-purple-500 text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition shadow-lg shadow-purple-600/20 cursor-pointer w-fit">
        <i class="fa-solid fa-right-to-bracket"></i>
        <span>Check-in Kode Booking</span>
    </button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <a href="{{ route('staff.bookings') }}" class="bg-[#12131a] border border-slate-800/80 hover:border-purple-500/50 rounded-xl p-4 transition">
        <div class="flex justify-between items-start text-slate-400 mb-2">
            <span class="text-xs font-medium">Booking hari ini</span>
            <i class="fa-regular fa-calendar text-xs"></i>
        </div>
        <h3 class="text-2xl font-bold text-white">{{ $bookingHariIni }}</h3>
        <p class="text-[11px] text-slate-400 mt-1">{{ $bookingAkanDatang }} akan datang</p>
    </a>

    <a href="{{ route('staff.sessions') }}" class="bg-[#12131a] border border-slate-800/80 hover:border-purple-500/50 rounded-xl p-4 transition">
        <div class="flex justify-between items-start text-slate-400 mb-2">
            <span class="text-xs font-medium">Sesi aktif</span>
            <i class="fa-regular fa-clock text-xs"></i>
        </div>
        <h3 class="text-2xl font-bold text-white">{{ $sesiAktifCount }}</h3>
        <p class="text-[11px] text-slate-400 mt-1">dari {{ $totalPerangkat }} perangkat</p>
    </a>

    <a href="{{ route('staff.devices') }}" class="bg-[#12131a] border border-slate-800/80 hover:border-purple-500/50 rounded-xl p-4 transition">
        <div class="flex justify-between items-start text-slate-400 mb-2">
            <span class="text-xs font-medium">Perangkat siap</span>
            <i class="fa-regular fa-square-check text-xs"></i>
        </div>
        <h3 class="text-2xl font-bold text-white">{{ $perangkatSiap }}</h3>
        <p class="text-[11px] text-slate-400 mt-1">siap digunakan</p>
    </a>

    <a href="{{ route('staff.maintenance') }}" class="bg-[#12131a] border border-slate-800/80 hover:border-purple-500/50 rounded-xl p-4 transition">
        <div class="flex justify-between items-start text-slate-400 mb-2">
            <span class="text-xs font-medium">Perlu maintenance</span>
            <i class="fa-solid fa-wrench text-xs"></i>
        </div>
        <h3 class="text-2xl font-bold text-white">{{ $perluMaintenance }}</h3>
        <p class="text-[11px] text-slate-400 mt-1">{{ $perangkatMaintenance->nama_device ?? 'Semua perangkat siap' }}</p>
    </a>
</div>

<section class="bg-[#12131a] border border-slate-800/80 rounded-xl p-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
        <div>
            <h3 class="text-sm font-bold text-white">Agenda booking terdekat</h3>
            <p class="text-[11px] text-slate-400 mt-1">Jadwal berikutnya yang perlu disiapkan.</p>
        </div>
        <a href="{{ route('staff.bookings') }}" class="text-xs text-purple-400 hover:text-purple-300 font-medium">Semua booking &rarr;</a>
    </div>

    <div class="divide-y divide-slate-800/60">
        @forelse($agendaBooking as $booking)
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 py-3 first:pt-0 last:pb-0">
                <div class="sm:w-32 shrink-0">
                    <p class="text-sm font-semibold text-white">{{ \Carbon\Carbon::parse($booking->waktu_mulai)->format('H.i') }}</p>
                    <p class="text-[11px] text-slate-400">{{ \Carbon\Carbon::parse($booking->waktu_mulai)->format('d M Y') }}</p>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-white truncate">{{ $booking->device->nama_device ?? 'Perangkat' }}</p>
                    <p class="text-[11px] text-slate-400 truncate">{{ $booking->user->nama ?? 'Pelanggan' }} &middot; {{ $booking->kode_booking }}</p>
                    <p class="text-[10px] text-slate-500">{{ $booking->durasi }} jam</p>
                </div>
                <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-emerald-500/10 px-2.5 py-1 text-[10px] font-medium text-emerald-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Menunggu
                </span>
            </div>
        @empty
            <div class="py-8 text-center">
                <i class="fa-regular fa-calendar-check text-lg text-slate-600 mb-2"></i>
                <p class="text-xs text-slate-400">Belum ada booking terjadwal selanjutnya.</p>
            </div>
        @endforelse
    </div>
</section>

<div id="modal-checkin-kode"
     onclick="if (event.target === this) closeCheckinModal()"
     class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-xs items-center justify-center p-4">
    <div class="w-full max-w-md bg-[#12131a] border border-slate-800 rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-800/80">
            <div>
                <h3 class="text-sm font-bold text-white">Check-in Kode Booking</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Masukkan kode booking untuk melihat detail sebelum check-in.</p>
            </div>
            <button type="button"
                    onclick="closeCheckinModal()"
                    class="text-slate-400 hover:text-white p-1 transition cursor-pointer"
                    aria-label="Tutup modal">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <div class="p-5 space-y-4">
            <div class="flex gap-2">
                <input type="text"
                       id="checkin-kode-input"
                       placeholder="Contoh: BK-17893"
                       class="flex-1 bg-[#181924] border border-slate-800 rounded-lg px-3 py-2.5 text-xs text-white uppercase placeholder-slate-500 focus:outline-none focus:border-purple-600">
                <button type="button"
                        id="checkin-search-btn"
                        onclick="lookupBookingCode()"
                        class="bg-[#232534] hover:bg-purple-600 text-white text-xs font-semibold px-4 rounded-lg transition cursor-pointer">
                    Cari
                </button>
            </div>

            <div id="checkin-lookup-error" class="hidden p-3 rounded-lg bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs"></div>

            <div id="checkin-detail-box" class="hidden bg-[#181924] border border-slate-800/80 rounded-xl p-4 space-y-3">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-800/80">
                    <div>
                        <p class="text-[11px] text-slate-400">Kode Booking</p>
                        <p id="detail-kode" class="text-sm font-bold text-white"></p>
                    </div>
                    <span id="detail-status-badge" class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold"></span>
                </div>

                <div class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-xs">
                    <div>
                        <p class="text-[11px] text-slate-400">Pelanggan</p>
                        <p id="detail-pelanggan" class="font-medium text-white truncate"></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400">Perangkat</p>
                        <p id="detail-device" class="font-medium text-white truncate"></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400">Jadwal</p>
                        <p id="detail-jadwal" class="font-medium text-white"></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400">Durasi</p>
                        <p id="detail-durasi" class="font-medium text-white"></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400">Total</p>
                        <p id="detail-total" class="font-semibold text-purple-400"></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400">Pembayaran</p>
                        <span id="detail-payment-badge" class="inline-flex mt-0.5 px-2 py-0.5 rounded text-[10px] font-semibold"></span>
                    </div>
                </div>

                <p id="detail-checkin-note" class="hidden text-[11px] text-amber-400 bg-amber-500/10 border border-amber-500/20 rounded-lg px-3 py-2"></p>

                <form id="modal-checkin-form"
                      method="POST"
                      action=""
                      onsubmit="return confirm('Check-in booking ini dan mulai sesi?')"
                      class="pt-2 flex items-center justify-end gap-2">
                    @csrf
                    <button type="button"
                            onclick="closeCheckinModal()"
                            class="px-4 py-2 rounded-lg bg-[#232534] hover:bg-slate-700 text-slate-300 text-xs font-medium transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            id="modal-checkin-submit"
                            class="px-4 py-2 rounded-lg bg-purple-600 hover:bg-purple-500 text-white text-xs font-semibold transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        Check-in Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const checkinModal = document.getElementById('modal-checkin-kode');
    const kodeInput = document.getElementById('checkin-kode-input');
    const searchBtn = document.getElementById('checkin-search-btn');
    const errorBox = document.getElementById('checkin-lookup-error');
    const detailBox = document.getElementById('checkin-detail-box');
    const checkinForm = document.getElementById('modal-checkin-form');
    const checkinSubmit = document.getElementById('modal-checkin-submit');

    function openCheckinModal() {
        checkinModal.classList.remove('hidden');
        checkinModal.classList.add('flex');
        kodeInput.value = '';
        errorBox.classList.add('hidden');
        detailBox.classList.add('hidden');
        setTimeout(() => kodeInput.focus(), 50);
    }

    function closeCheckinModal() {
        checkinModal.classList.add('hidden');
        checkinModal.classList.remove('flex');
    }

    async function lookupBookingCode() {
        const kode = kodeInput.value.trim();
        errorBox.classList.add('hidden');
        detailBox.classList.add('hidden');

        if (!kode) {
            errorBox.textContent = 'Masukkan kode booking terlebih dahulu.';
            errorBox.classList.remove('hidden');
            kodeInput.focus();
            return;
        }

        searchBtn.disabled = true;
        searchBtn.textContent = 'Mencari...';

        try {
            const url = `{{ route('staff.booking.lookup') }}?kode=${encodeURIComponent(kode)}`;
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
            });
            const data = await response.json();

            if (!response.ok) {
                errorBox.textContent = data.message || 'Kode booking tidak ditemukan.';
                errorBox.classList.remove('hidden');
                return;
            }

            renderBookingDetail(data);
        } catch (error) {
            errorBox.textContent = 'Gagal mengambil data booking. Coba lagi.';
            errorBox.classList.remove('hidden');
        } finally {
            searchBtn.disabled = false;
            searchBtn.textContent = 'Cari';
        }
    }

    function renderBookingDetail(data) {
        document.getElementById('detail-kode').textContent = data.kode_booking;
        document.getElementById('detail-pelanggan').textContent = data.pelanggan;
        document.getElementById('detail-device').textContent = data.device;
        document.getElementById('detail-jadwal').textContent = data.jadwal;
        document.getElementById('detail-durasi').textContent = data.durasi;
        document.getElementById('detail-total').textContent = data.total_harga;

        const statusBadge = document.getElementById('detail-status-badge');
        const statusClasses = {
            menunggu: 'bg-emerald-500/10 text-emerald-400',
            bermain: 'bg-purple-500/10 text-purple-400',
            selesai: 'bg-slate-500/10 text-slate-400',
            dibatalkan: 'bg-rose-500/10 text-rose-400',
        };
        statusBadge.className = 'inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold ' +
            (statusClasses[data.status] || 'bg-slate-500/10 text-slate-400');
        statusBadge.textContent = data.status.charAt(0).toUpperCase() + data.status.slice(1);

        const paymentBadge = document.getElementById('detail-payment-badge');
        const isPaid = data.status_pembayaran === 'berhasil';
        paymentBadge.className = 'inline-flex mt-0.5 px-2 py-0.5 rounded text-[10px] font-semibold ' +
            (isPaid ? 'bg-emerald-500/10 text-emerald-400' : 'bg-amber-500/10 text-amber-400');
        paymentBadge.textContent = isPaid ? 'Lunas' : data.status_pembayaran.charAt(0).toUpperCase() + data.status_pembayaran.slice(1);

        const noteEl = document.getElementById('detail-checkin-note');
        checkinForm.action = data.checkin_url;
        checkinSubmit.disabled = !data.can_checkin;

        if (!data.can_checkin) {
            noteEl.textContent = `Booking berstatus "${data.status}" tidak dapat di-check-in.`;
            noteEl.classList.remove('hidden');
        } else {
            noteEl.classList.add('hidden');
        }

        detailBox.classList.remove('hidden');
    }

    kodeInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            lookupBookingCode();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !checkinModal.classList.contains('hidden')) {
            closeCheckinModal();
        }
    });
</script>
@endsection
