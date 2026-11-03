// =========================================================
// SCRIPT UTAMA - DONASI BUKU KITA
// =========================================================

// --- 1. DATA BUKU (Untuk Dashboard) ---
const daftarBuku = [
    { id: 1, judul: "Matematika Kurikulum Merdeka", mapel: "Matematika", jenjang: "SMP / Kelas 7", status: "Tersedia", img: "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?q=80&w=400&auto=format&fit=crop" },
    { id: 2, judul: "Buku Paket IPA Terpadu", mapel: "Ilmu Pengetahuan Alam", jenjang: "SD / Kelas 5", status: "Didonasikan", img: "https://images.unsplash.com/photo-1532012197267-da84d127e765?q=80&w=400&auto=format&fit=crop" },
    { id: 3, judul: "LKS Bahasa Indonesia", mapel: "Bahasa Indonesia", jenjang: "SMA / Kelas 10", status: "Tersedia", img: "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?q=80&w=400&auto=format&fit=crop" },
    { id: 4, judul: "Modul Pembelajaran Tematik", mapel: "Tematik", jenjang: "SD / Kelas 3", status: "Didonasikan", img: "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=400&auto=format&fit=crop" },
    { id: 5, judul: "Buku Cerita Rakyat Nusantara", mapel: "Bahasa Indonesia", jenjang: "SD / Kelas 4", status: "Tersedia", img: "https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=400&auto=format&fit=crop" },
    { id: 6, judul: "Pengantar Ilmu Ekonomi", mapel: "Ekonomi", jenjang: "SMA / Kelas 11", status: "Tersedia", img: "https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=400&auto=format&fit=crop" }
];

// --- 2. DATA SEKOLAH BINAAN (Untuk Halaman Sekolah) ---
const daftarSekolah = [
    { id: "SCH-01", nama: "SDN 1 Supiori", lokasi: "Kab. Supiori, Papua", kebutuhan: "Buku Paket IPA & Matematika Kelas 5", target: 100, terkumpul: 45 },
    { id: "SCH-02", nama: "SD Filial Pelosok", lokasi: "Nusa Tenggara Timur", kebutuhan: "Modul Pembelajaran Tematik Kelas 3", target: 150, terkumpul: 120 },
    { id: "SCH-03", nama: "SMPN 2 Sumba Barat", lokasi: "Sumba Barat, NTT", kebutuhan: "Buku LKS Bahasa Indonesia Kelas 7 & 8", target: 200, terkumpul: 10 },
    { id: "SCH-04", nama: "SDN 3 Kalimantan Barat", lokasi: "Kalimantan Barat", kebutuhan: "Buku Cerita & Ensiklopedia Anak", target: 80, terkumpul: 75 }
];

// =========================================================
// FUNGSI-FUNGSI
// =========================================================

// A. Render Katalog Buku (Dashboard)
function renderKatalogBuku(dataBuku) {
    const container = document.getElementById('katalog-container');
    if (!container) return;

    container.innerHTML = ''; // Kosongkan container

    if (dataBuku.length === 0) {
        container.innerHTML = '<p style="text-align:center; width:100%;">Buku tidak ditemukan.</p>';
        return;
    }

    dataBuku.forEach(buku => {
        const card = document.createElement('div');
        card.className = 'card-buku';
        
        // Tentukan warna badge
        const badgeClass = buku.status === 'Tersedia' ? 'badge-tersedia' : 'badge-donasi';

        card.innerHTML = `
            <img src="${buku.img}" alt="${buku.judul}" class="buku-img">
            <div class="card-body">
                <span class="badge-status ${badgeClass}">${buku.status}</span>
                <h3>${buku.judul}</h3>
                <p class="mapel">${buku.mapel}</p>
                <p class="jenjang">${buku.jenjang}</p>
            </div>
        `;
        container.appendChild(card);
    });
}

// B. Filter Pencarian Buku
function setupPencarianBuku() {
    const searchInput = document.getElementById('search-buku');
    if (!searchInput) return;

    searchInput.addEventListener('input', (e) => {
        const keyword = e.target.value.toLowerCase();
        const filtered = daftarBuku.filter(buku => 
            buku.judul.toLowerCase().includes(keyword) || 
            buku.mapel.toLowerCase().includes(keyword)
        );
        renderKatalogBuku(filtered);
    });
}

// C. Render Sekolah Binaan
function renderSekolahBinaan() {
    const container = document.getElementById('sekolah-container');
    if (!container) return;

    container.innerHTML = '';

    daftarSekolah.forEach(sekolah => {
        const persentase = Math.round((sekolah.terkumpul / sekolah.target) * 100);
        
        const card = document.createElement('div');
        card.className = 'card-sekolah';
        card.innerHTML = `
            <div class="info-sekolah">
                <h3>${sekolah.nama}</h3>
                <p>📍 ${sekolah.lokasi}</p>
                <p style="margin-top: 5px; font-size: 0.85rem; color: #6b7280;">Butuh: ${sekolah.kebutuhan}</p>
            </div>
            <div class="progress-container">
                <div class="progress-label">
                    <span>Terkumpul: ${sekolah.terkumpul} / ${sekolah.target}</span>
                    <span>${persentase}%</span>
                </div>
                <div class="bar-bg">
                    <div class="bar-fill" data-target="${persentase}"></div>
                </div>
            </div>
        `;
        container.appendChild(card);
    });

    // Animasi Progress Bar
    setTimeout(() => {
        const bars = document.querySelectorAll('.bar-fill');
        bars.forEach(bar => {
            bar.style.width = bar.getAttribute('data-target') + '%';
        });
    }, 200);
}

// D. Isi Dropdown Sekolah di Form
function isiDropdownSekolah() {
    const select = document.getElementById('tujuan');
    if (!select) return;

    daftarSekolah.forEach(sekolah => {
        const option = document.createElement('option');
        option.value = sekolah.id;
        option.textContent = `${sekolah.nama} (${sekolah.lokasi})`;
        select.appendChild(option);
    });
}

// E. Handle Submit Form Donasi (Validasi Sederhana)
function handleFormDonasi() {
    const form = document.getElementById('form-donasi');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault(); // Mencegah reload

        const nama = document.getElementById('nama').value;
        const judul = document.getElementById('judul_buku').value;
        const jumlah = document.getElementById('jumlah').value;

        if (nama === "" || judul === "" || jumlah < 1) {
            alert("Mohon lengkapi data donasi Anda dengan benar.");
            return;
        }

        // Simulasi sukses
        alert(`Terima kasih, ${nama}!\nDonasi buku "${judul}" sebanyak ${jumlah} eksemplar berhasil dicatat. Tim kami akan menghubungi Anda via WhatsApp.`);
        form.reset();
    });
}

// =========================================================
// INISIALISASI SAAT HALAMAN DIMUAT
// =========================================================
document.addEventListener('DOMContentLoaded', () => {
    // Cek halaman mana yang sedang dibuka
    if (document.getElementById('katalog-container')) {
        renderKatalogBuku(daftarBuku); // Render semua buku
        setupPencarianBuku();          // Aktifkan fitur search
    }
    
    if (document.getElementById('sekolah-container')) {
        renderSekolahBinaan();
    }

    if (document.getElementById('form-donasi')) {
        isiDropdownSekolah();
        handleFormDonasi();
    }
});