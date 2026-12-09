// JavaScript REBOOK: konfirmasi, preview gambar, dan chat.
document.addEventListener('DOMContentLoaded', () => {

    // 1. Konfirmasi sebelum submit form (hapus, tolak, batalkan, dll.)
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', e => {
            if (!confirm(form.dataset.confirm)) e.preventDefault();
        });
    });

    // 2. Upload cover buku: preview + drag & drop + cek ukuran
    const input = document.getElementById('image');
    const zone = document.getElementById('dropzone');
    if (input && zone) {
        const preview = document.getElementById('dz-preview');
        const empty = document.getElementById('dz-empty');
        const error = document.getElementById('dz-error');
        const MAX = 2 * 1024 * 1024;

        const showFile = () => {
            error.textContent = '';
            const file = input.files[0];
            if (!file) return;
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                error.textContent = 'Format gambar harus JPG, PNG, atau WebP.';
                input.value = '';
                return;
            }
            if (file.size > MAX) {
                error.textContent = 'Ukuran gambar maksimal 2 MB.';
                input.value = '';
                return;
            }
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            empty.classList.add('d-none');
        };

        input.addEventListener('change', showFile);
        ['dragenter', 'dragover'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.add('drag'); }));
        ['dragleave', 'drop'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.remove('drag'); }));
        zone.addEventListener('drop', e => {
            if (e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                showFile();
            }
        });
    }

    // 3. Chat: scroll ke pesan terbaru + muat ulang pesan tiap 8 detik
    const box = document.getElementById('chat-messages');
    if (box) {
        const toBottom = () => { box.scrollTop = box.scrollHeight; };
        toBottom();

        const chatImage = document.getElementById('chat-image');
        const chatFile = document.getElementById('chat-file');
        if (chatImage && chatFile) {
            chatImage.addEventListener('change', () => {
                const f = chatImage.files[0];
                if (f && f.size > 2 * 1024 * 1024) {
                    chatFile.textContent = 'Gambar terlalu besar (maksimal 2 MB).';
                    chatImage.value = '';
                } else {
                    chatFile.textContent = f ? 'Gambar dipilih: ' + f.name : '';
                }
            });
        }

        setInterval(async () => {
            if (document.hidden) return;
            try {
                const res = await fetch(box.dataset.url, { credentials: 'same-origin' });
                const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                const fresh = doc.getElementById('chat-messages');
                if (fresh && fresh.innerHTML.trim() !== box.innerHTML.trim()) {
                    const atBottom = box.scrollHeight - box.scrollTop - box.clientHeight < 80;
                    box.innerHTML = fresh.innerHTML;
                    if (atBottom) toBottom();
                }
            } catch (err) { /* abaikan, coba lagi nanti */ }
        }, 8000);
    }
});
