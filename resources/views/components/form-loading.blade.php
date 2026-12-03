<script>
    document.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;

        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;

        const btn = e.submitter || form.querySelector('button[type="submit"], button:not([type])');
        if (!btn || btn.tagName !== 'BUTTON' || btn.disabled) return;

        const hasText = btn.textContent.trim().length > 0;

        btn.dataset.originalHtml = btn.innerHTML;
        btn.disabled = true;

        if (!btn.classList.contains('flex') && !btn.classList.contains('inline-flex')) {
            btn.classList.add('inline-flex', 'items-center', 'justify-center', 'gap-2');
        }
        btn.classList.add('opacity-75', 'cursor-not-allowed');

        const spinner = `
            <svg class="animate-spin h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
        `;

        btn.innerHTML = hasText ? `${spinner}<span>Memuat...</span>` : spinner;
    });

    window.addEventListener('pageshow', (e) => {
        if (!e.persisted) return;

        document.querySelectorAll('button[data-original-html]').forEach((btn) => {
            btn.disabled = false;
            btn.innerHTML = btn.dataset.originalHtml;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
            delete btn.dataset.originalHtml;
        });
    });
</script>
