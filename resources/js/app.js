import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Otomatis menambahkan tombol ikon mata (show/hide password) ke semua input type="password"
document.addEventListener('DOMContentLoaded', () => {
    const eyeOpenSvg = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>`;
    const eyeOffSvg = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>`;

    document.querySelectorAll('input[type="password"]').forEach((input) => {
        if (input.dataset.eyeAttached) return;
        input.dataset.eyeAttached = 'true';

        let container = input.parentElement;
        const alreadyWrapped = container && container.classList.contains('relative');

        if (!alreadyWrapped) {
            const wrapper = document.createElement('div');
            wrapper.className = 'relative w-full';
            container.insertBefore(wrapper, input);
            wrapper.appendChild(input);
            container = wrapper;
        }

        input.style.paddingRight = '2.75rem';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.tabIndex = -1;
        btn.setAttribute('aria-label', 'Tampilkan atau sembunyikan kata sandi');
        btn.className = 'absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#5B4E96] transition cursor-pointer bg-transparent border-0 focus:outline-none';
        btn.innerHTML = eyeOpenSvg;

        btn.addEventListener('click', () => {
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.innerHTML = isPassword ? eyeOffSvg : eyeOpenSvg;
        });

        container.appendChild(btn);
    });
});