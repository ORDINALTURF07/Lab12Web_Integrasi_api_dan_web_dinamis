// Fetch/AJAX untuk endpoint api/artikel.php (Praktikum 12).
// Semua teks dari server dimasukkan lewat textContent agar HTML tidak dieksekusi.

const app = document.getElementById('app-artikel');
const API_URL = app ? app.dataset.api : '';
const CSRF_TOKEN = app ? app.dataset.csrf : '';

let editId = null; // null = mode tambah (POST), angka = mode ubah (PUT)

// Request JSON: periksa response.ok dan flag success sebelum dipakai.
async function apiRequest(url, options = {}) {
    const response = await fetch(url, options);
    let result = null;
    try {
        result = await response.json();
    } catch (e) {
        throw new Error(`Respons bukan JSON (HTTP ${response.status})`);
    }
    if (!response.ok || !result.success) {
        throw new Error(result.message || `HTTP ${response.status}`);
    }
    return result;
}

function writeHeaders() {
    return {
        'Content-Type': 'application/json',
        'X-CSRF-Token': CSRF_TOKEN
    };
}

/* ---------- GET: tampilkan daftar ---------- */
async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const result = await apiRequest(API_URL);

        container.replaceChildren();
        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            item.className = 'api-item';

            const judul = document.createElement('h3');
            const isi = document.createElement('p');
            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;

            const aksi = document.createElement('div');
            aksi.className = 'api-actions';

            const btnUbah = document.createElement('button');
            btnUbah.type = 'button';
            btnUbah.className = 'btn btn-sm btn-light';
            btnUbah.textContent = 'Ubah';
            btnUbah.addEventListener('click', () => mulaiUbah(artikel));

            const btnHapus = document.createElement('button');
            btnHapus.type = 'button';
            btnHapus.className = 'btn btn-sm btn-danger';
            btnHapus.textContent = 'Hapus';
            btnHapus.addEventListener('click', () => hapusArtikel(artikel));

            aksi.append(btnUbah, btnHapus);
            item.append(judul, isi, aksi);
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

/* ---------- POST / PUT: simpan form ---------- */
const form = document.getElementById('form-artikel');
const pesan = document.getElementById('pesan-api');
const btnBatal = document.getElementById('btn-batal');

function setMode(id) {
    editId = id;
    document.getElementById('judul-form').textContent =
        id === null ? 'Tambah Artikel (POST)' : `Ubah Artikel #${id} (PUT)`;
    document.getElementById('btn-simpan').textContent =
        id === null ? 'Simpan Artikel' : 'Simpan Perubahan';
    btnBatal.style.display = id === null ? 'none' : 'inline-block';
}

function mulaiUbah(artikel) {
    setMode(artikel.id);
    document.getElementById('judul').value = artikel.judul;
    document.getElementById('isi').value = artikel.isi;
    pesan.textContent = '';
    form.scrollIntoView({ behavior: 'smooth' });
}

btnBatal.addEventListener('click', () => {
    form.reset();
    setMode(null);
    pesan.textContent = '';
});

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
        judul: document.getElementById('judul').value.trim(),
        isi: document.getElementById('isi').value.trim()
    };
    pesan.textContent = 'Mengirim data...';

    const url = editId === null ? API_URL : `${API_URL}?id=${editId}`;
    const method = editId === null ? 'POST' : 'PUT';

    try {
        const result = await apiRequest(url, {
            method,
            headers: writeHeaders(),
            body: JSON.stringify(payload)
        });
        pesan.textContent = result.message;
        form.reset();
        setMode(null);
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
});

/* ---------- DELETE ---------- */
async function hapusArtikel(artikel) {
    if (!confirm(`Hapus artikel "${artikel.judul}"?`)) return;

    try {
        const result = await apiRequest(`${API_URL}?id=${artikel.id}`, {
            method: 'DELETE',
            headers: writeHeaders()
        });
        pesan.textContent = result.message;
        if (editId === artikel.id) {
            form.reset();
            setMode(null);
        }
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Gagal: ' + error.message;
    }
}

document.addEventListener('DOMContentLoaded', loadArtikel);
