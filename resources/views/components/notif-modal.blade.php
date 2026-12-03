@php
    $isSuccess = session()->has('success');
    $notifMessage = session('success') ?? session('error');
@endphp

@if($notifMessage)
    <div id="notif-modal"
         onclick="if (event.target === this) closeNotifModal()"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-xs p-4">
        <div class="w-full max-w-sm rounded-2xl border {{ $isSuccess ? 'border-emerald-500/30' : 'border-rose-500/30' }} bg-[#141221] p-6 text-center shadow-2xl">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full {{ $isSuccess ? 'bg-emerald-500/15 text-emerald-400' : 'bg-rose-500/15 text-rose-400' }}">
                @if($isSuccess)
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                @else
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.65 18.5h16.7a1 1 0 00.86-1.5l-7.5-13a1 1 0 00-1.72 0z" />
                    </svg>
                @endif
            </div>

            <h3 class="text-base font-bold text-white">
                {{ $isSuccess ? 'Berhasil' : 'Terjadi Kesalahan' }}
            </h3>
            <p class="mt-2 text-xs leading-relaxed text-slate-300">
                {{ $notifMessage }}
            </p>

            <button type="button"
                    onclick="closeNotifModal()"
                    class="mt-5 w-full rounded-xl {{ $isSuccess ? 'bg-purple-600 hover:bg-purple-500' : 'bg-rose-600 hover:bg-rose-500' }} py-2.5 text-xs font-semibold text-white transition cursor-pointer">
                Oke
            </button>
        </div>
    </div>

    <script>
        function closeNotifModal() {
            const modal = document.getElementById('notif-modal');
            if (modal) modal.remove();
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeNotifModal();
        });

        let notifTimer = setTimeout(closeNotifModal, 3000);

        function closeNotifModal() {
            clearTimeout(notifTimer);
            const modal = document.getElementById('notif-modal');
            if (!modal) return;

            modal.remove();
            window.dispatchEvent(new CustomEvent('notif:closed'));
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeNotifModal();
        });
    </script>
@endif
