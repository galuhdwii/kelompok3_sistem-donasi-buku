document.addEventListener('DOMContentLoaded', () => {
    // 1. Live Search & Filter Katalog Buku (Manipulasi DOM)
    const searchInput = document.getElementById('search-buku');
    const filterStatus = document.getElementById('filter-status');
    const filterJenjang = document.getElementById('filter-jenjang');
    const bukuCards = document.querySelectorAll('.card-buku[data-judul]');
    const emptyState = document.getElementById('empty-katalog');

    function filterKatalog() {
        if (!bukuCards.length) return;

        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const status = (filterStatus?.value || '').toLowerCase();
        const jenjang = (filterJenjang?.value || '').toLowerCase();

        let visibleCount = 0;

        bukuCards.forEach(card => {
            const judul = card.dataset.judul || '';
            const mapel = card.dataset.mapel || '';
            const cardStatus = card.dataset.status || '';
            const cardJenjang = card.dataset.jenjang || '';

            const matchKeyword = judul.includes(keyword) || mapel.includes(keyword);
            const matchStatus = !status || cardStatus === status;
            const matchJenjang = !jenjang || cardJenjang.includes(jenjang);

            if (matchKeyword && matchStatus && matchJenjang) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    searchInput?.addEventListener('input', filterKatalog);
    filterStatus?.addEventListener('change', filterKatalog);
    filterJenjang?.addEventListener('change', filterKatalog);

    // 2. Animasi Progress Bar Sekolah Binaan
    const progressBars = document.querySelectorAll('.bar-fill');
    if (progressBars.length) {
        setTimeout(() => {
            progressBars.forEach(bar => {
                bar.style.width = (bar.getAttribute('data-target') || 0) + '%';
            });
        }, 150);
    }

    // 3. Toggle Form Tambah Sekolah Binaan
    const btnToggleSekolah = document.getElementById('btn-toggle-sekolah');
    const boxFormSekolah = document.getElementById('box-form-sekolah');
    if (btnToggleSekolah && boxFormSekolah) {
        btnToggleSekolah.addEventListener('click', () => {
            boxFormSekolah.classList.toggle('hidden');
        });
    }

    // 4. Validasi Sisi Klien (Client-Side Form Validation)
    const validatedForms = document.querySelectorAll('form[data-validate="true"]');
    validatedForms.forEach(form => {
        form.addEventListener('submit', (e) => {
            let valid = true;

            form.querySelectorAll('.error-msg.js-error').forEach(el => el.remove());
            form.querySelectorAll('.input-invalid').forEach(el => el.classList.remove('input-invalid'));

            const requiredFields = form.querySelectorAll('[data-required="true"]');
            requiredFields.forEach(field => {
                const value = field.value.trim();
                let errorText = '';

                if (value === '') {
                    errorText = 'Kolom ini wajib diisi.';
                } else if (field.type === 'number' && Number(value) < Number(field.min || 1)) {
                    errorText = `Nilai minimal adalah ${field.min || 1}.`;
                } else if (field.type === 'tel' && !/^[0-9+\-\s]{9,18}$/.test(value)) {
                    errorText = 'Format nomor WhatsApp tidak valid (9-18 digit).';
                }

                if (errorText) {
                    valid = false;
                    field.classList.add('input-invalid');
                    const span = document.createElement('span');
                    span.className = 'error-msg js-error';
                    span.textContent = errorText;
                    field.parentElement.appendChild(span);
                }
            });

            if (!valid) {
                e.preventDefault();
            }
        });
    });

    // 5. Konfirmasi Hapus Data
    const deleteForms = document.querySelectorAll('form.form-delete');
    deleteForms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const label = form.dataset.label || 'data ini';
            if (!confirm(`Yakin ingin menghapus ${label}? Tindakan ini tidak bisa dibatalkan.`)) {
                e.preventDefault();
            }
        });
    });
});