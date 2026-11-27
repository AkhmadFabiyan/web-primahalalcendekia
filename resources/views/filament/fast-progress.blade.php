{{-- Progress "terasa cepat": naik cepat ke ~90%, lalu menunggu sampai upload/simpan benar-benar selesai.
     1) Garis di atas layar untuk upload & simpan. 2) Isian warna tema (kuning) di dalam kotak file FilePond saat upload. --}}
<style>
    #phc-fast-progress { position: fixed; top: 0; left: 0; z-index: 99999; height: 4px; width: 0; opacity: 0; pointer-events: none;
        background: linear-gradient(90deg, var(--primary-400), var(--primary-600)); box-shadow: 0 0 10px var(--primary-500), 0 0 4px var(--primary-500);
        transition: width .2s ease-out, opacity .3s; }
    .phc-fp-busy .filepond--file-status-main,
    .phc-fp-busy .filepond--progress-indicator { visibility: hidden; }
    .phc-fp-fill { position: absolute; inset: 0 auto 0 0; width: 0; pointer-events: none; border-radius: inherit;
        background: color-mix(in oklab, var(--primary-500) 55%, transparent); transition: width .15s linear; }
    .phc-fp-label { font-size: .75em; font-weight: 600; line-height: 1.2; }
</style>
<div id="phc-fast-progress" aria-hidden="true"></div>
<script>
(() => {
    // Kurva eksponensial: ~60% dalam 0,3 dtk, ~86% dalam 0,6 dtk, tidak pernah lewat 90%.
    const fake = (startedAt) => 90 * (1 - Math.exp(-(performance.now() - startedAt) / 300));

    // --- 1. Garis di atas layar ---
    const bar = document.getElementById('phc-fast-progress');
    let active = 0, barStartedAt = 0, barRaf = null;
    const barTick = () => { bar.style.width = fake(barStartedAt) + '%'; barRaf = requestAnimationFrame(barTick); };
    const start = () => {
        if (active++ > 0) return;
        barStartedAt = performance.now();
        bar.style.transition = 'none';
        bar.style.width = '0';
        bar.style.opacity = '1';
        void bar.offsetWidth;
        bar.style.transition = '';
        barTick();
    };
    const done = () => {
        if (active === 0 || --active > 0) return;
        cancelAnimationFrame(barRaf);
        bar.style.width = '100%';
        setTimeout(() => { if (active === 0) bar.style.opacity = '0'; }, 250);
    };

    // --- 2. Isian di dalam kotak file FilePond ---
    const items = new Map(); // id file -> { el, fill, label, raf }
    const itemStart = (id) => {
        if (!id || items.has(id)) return;
        const state = { el: null, fill: null, label: null, raf: null };
        items.set(id, state);
        const startedAt = performance.now();
        const tick = () => {
            if (!state.el) {
                // Kotak file kadang belum ada di halaman saat upload dimulai: coba lagi di frame berikutnya.
                const el = document.getElementById('filepond--item-' + id);
                const file = el?.querySelector('.filepond--file');
                if (file) {
                    state.el = el;
                    state.fill = Object.assign(document.createElement('div'), { className: 'phc-fp-fill' });
                    state.label = Object.assign(document.createElement('span'), { className: 'phc-fp-label' });
                    file.prepend(state.fill);
                    file.querySelector('.filepond--file-status')?.prepend(state.label);
                    el.classList.add('phc-fp-busy');
                }
            }
            if (state.el) {
                const p = fake(startedAt);
                state.fill.style.width = p + '%';
                state.label.textContent = 'Mengunggah ' + Math.floor(p) + '%';
            }
            state.raf = requestAnimationFrame(tick);
        };
        tick();
    };
    const itemDone = (id) => {
        const state = items.get(id);
        if (!state) return;
        items.delete(id);
        cancelAnimationFrame(state.raf);
        if (!state.el) return;
        state.fill.style.width = '100%';
        state.label.textContent = 'Mengunggah 100%';
        setTimeout(() => { state.fill.remove(); state.label.remove(); state.el.classList.remove('phc-fp-busy'); }, 300);
    };

    document.addEventListener('FilePond:processfilestart', (e) => {
        const id = e.detail?.file?.id;
        if (!id || items.has(id)) return;
        start();
        itemStart(id);
    });
    ['FilePond:processfile', 'FilePond:processfileabort', 'FilePond:processfilerevert', 'FilePond:removefile']
        .forEach((name) => document.addEventListener(name, (e) => {
            if (items.has(e.detail?.file?.id)) { itemDone(e.detail.file.id); done(); }
        }));

    // Upload via <input wire:model> biasa.
    window.addEventListener('livewire-upload-start', start);
    ['livewire-upload-finish', 'livewire-upload-error', 'livewire-upload-cancel']
        .forEach((e) => window.addEventListener(e, done));

    // Simpan / update / aksi: hanya request yang memanggil method, bukan polling ($refresh), $commit, atau ketikan live.
    const isUserAction = (body) => {
        try {
            return JSON.parse(body).components.some((c) =>
                (c.calls || []).some((call) => !['$refresh', '$commit', '__dispatch'].includes(call.method)));
        } catch (e) {
            return false;
        }
    };
    document.addEventListener('livewire:init', () => {
        Livewire.hook('request', ({ payload, respond, fail }) => {
            if (!isUserAction(payload)) return;
            start();
            respond(done);
            fail(done);
        });
    });
})();
</script>
