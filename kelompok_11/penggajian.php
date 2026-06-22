<?php
require 'koneksi.php';
requireLogin();
$message = '';
$messageType = 'success';
$hasPotongan = $conn->query("SHOW COLUMNS FROM penggajian LIKE 'potongan'")->num_rows > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $karyawanId = intval($_POST['karyawan_id'] ?? 0);
    $periode = escape($_POST['periode'] ?? '');
    $tanggal = escape($_POST['tanggal'] ?? date('Y-m-d'));
    $potongan = intval($_POST['potongan'] ?? 0);

    if (!$karyawanId || $periode === '') {
        $message = 'Pilih karyawan dan periode penggajian terlebih dahulu.';
        $messageType = 'error';
    } else {
        $already = $conn->query("SELECT id FROM penggajian WHERE karyawan_id=$karyawanId AND periode='$periode' LIMIT 1");
        if ($already && $already->num_rows) {
            $message = 'Data penggajian sudah ada untuk karyawan ini pada periode yang sama.';
            $messageType = 'error';
        } else {
            $karyawan = $conn->query("SELECT * FROM karyawan WHERE id=$karyawanId")->fetch_assoc();
            if ($karyawan) {
                $result = $conn->query("SELECT nilai FROM gaji_pokok WHERE pendidikan='{$karyawan['pendidikan']}' LIMIT 1");
                $gajiPokok = $result && $result->num_rows ? intval($result->fetch_assoc()['nilai']) : 0;
                $tunjangan = $karyawan['jk'] === 'LK' ? intval(0.2 * $gajiPokok) : intval(0.1 * $gajiPokok);
                $gajiBersih = max(0, $gajiPokok + $tunjangan - $potongan);
                if ($hasPotongan) {
                    $insert = $conn->query("INSERT INTO penggajian (karyawan_id, periode, tanggal, gaji_pokok, tunjangan, potongan, gaji_bersih) VALUES ($karyawanId, '$periode', '$tanggal', $gajiPokok, $tunjangan, $potongan, $gajiBersih)");
                } else {
                    $insert = $conn->query("INSERT INTO penggajian (karyawan_id, periode, tanggal, gaji_pokok, tunjangan, gaji_bersih) VALUES ($karyawanId, '$periode', '$tanggal', $gajiPokok, $tunjangan, $gajiBersih)");
                }
                if ($insert) {
                    $message = 'Transaksi penggajian berhasil ditambahkan.';
                    $messageType = 'success';
                } else {
                    $message = 'Gagal menyimpan penggajian: ' . $conn->error;
                    $messageType = 'error';
                }
            } else {
                $message = 'Karyawan terpilih tidak ditemukan.';
                $messageType = 'error';
            }
        }
    }
}

if (isset($_GET['aksi']) && $_GET['aksi'] === 'hapus' && isset($_GET['id'])) {
    $hapusId = intval($_GET['id']);
    $conn->query("DELETE FROM penggajian WHERE id=$hapusId");
    redirect('penggajian.php');
}

$selectPotongan = $hasPotongan ? 'p.potongan,' : '0 AS potongan,';

// PAGINATION: determine current page, total rows, and offset for SQL LIMIT
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$countResult = $conn->query('SELECT COUNT(*) AS total FROM penggajian');
$totalRows = $countResult ? intval($countResult->fetch_assoc()['total']) : 0;
$totalPages = max(1, (int) ceil($totalRows / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$query = "SELECT p.id, p.periode, p.tanggal, k.nik, k.nama, k.pendidikan, k.jk, $selectPotongan p.gaji_pokok, p.tunjangan, p.gaji_bersih
          FROM penggajian p
          JOIN karyawan k ON p.karyawan_id = k.id
          ORDER BY p.tanggal DESC
          LIMIT $offset, $perPage";
$result = $conn->query($query);

// PAGINATION: build list of page numbers to show in UI
$pageLinks = [];
$maxLinks = 10;
$startPage = max(1, $page - floor($maxLinks / 2));
$endPage = min($totalPages, $startPage + $maxLinks - 1);
$startPage = max(1, $endPage - $maxLinks + 1);
for ($i = $startPage; $i <= $endPage; $i++) {
    $pageLinks[] = $i;
}

function formatPeriode($periode) {
    $bulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    if (preg_match('/^(\d{4})-(\d{2})$/', $periode, $matches)) {
        return ($bulan[$matches[2]] ?? $matches[2]) . ' ' . $matches[1];
    }
    return $periode;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Penggajian - Payroll PT MANU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        #searchResults { max-height: 260px; overflow-y: auto; }
        .search-item:hover { background-color: #eff6ff; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">
<header class="topbar">
    <div class="brand">PT MANU Payroll</div>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="karyawan.php">Karyawan</a>
        <a href="penggajian.php">Penggajian</a>
        <a href="laporan_bulanan.php">Laporan Bulanan</a>
        <a href="laporan_tahunan.php">Laporan Tahunan</a>
        <a href="laporan_tertinggi.php">Tertinggi</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>
<main class="container mx-auto px-4 py-8">
    <div class="grid gap-6 xl:grid-cols-[1.05fr_1fr]">
        <section class="rounded-3xl bg-white p-8 shadow-xl">
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900">Input Penggajian</h2>
                    <p class="mt-1 text-sm text-slate-500">Cari karyawan dengan cepat dan simpan transaksi payroll otomatis.</p>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="mb-6 rounded-3xl border px-5 py-4 text-sm <?= $messageType === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-rose-200 bg-rose-50 text-rose-800' ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="" id="formPenggajian" class="space-y-6">
                <div>
                    <label for="employeeSearch" class="mb-2 block text-sm font-semibold text-slate-700">Cari Karyawan (NIK / Nama)</label>
                    <div class="relative">
                        <input id="employeeSearch" type="search" autocomplete="off" class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200" placeholder="Ketik minimal 2 karakter...">
                        <ul id="searchResults" class="search-results absolute inset-x-0 top-full z-20 mt-2 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl hidden"></ul>
                    </div>
                </div>

                <input type="hidden" name="karyawan_id" id="karyawanId">
                <input type="hidden" name="potongan" id="potonganRaw" value="0">

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">NIK</label>
                        <input id="nik" type="text" readonly class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900" placeholder="Pilih karyawan terlebih dahulu">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Nama</label>
                        <input id="nama" type="text" readonly class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900" placeholder="Pilih karyawan terlebih dahulu">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Jabatan</label>
                        <input id="jabatan" type="text" readonly class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900" placeholder="N/A">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Status Keluarga</label>
                        <input id="statusKeluarga" type="text" readonly class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900" placeholder="N/A">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Pendidikan</label>
                        <input id="pendidikan" type="text" readonly class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900" placeholder="N/A">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Periode</label>
                        <input type="month" name="periode" id="periode" value="<?= date('Y-m') ?>" required class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Tanggal Gaji</label>
                        <input type="date" name="tanggal" id="tanggal" value="<?= date('Y-m-d') ?>" required class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Potongan</label>
                        <input id="potonganDisplay" type="text" class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-200" placeholder="Rp 0">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Gaji Pokok</label>
                        <input id="gajiPokok" type="text" readonly class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900" placeholder="-">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Tunjangan</label>
                        <input id="tunjangan" type="text" readonly class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900" placeholder="-">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Gaji Bersih</label>
                        <input id="gajiBersih" type="text" readonly class="w-full rounded-3xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900" placeholder="-">
                    </div>
                </div>

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-3xl bg-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-200/30 transition hover:bg-sky-700">Simpan Penggajian</button>
            </form>
        </section>

        <section class="rounded-3xl bg-white p-8 shadow-xl">
            <div class="mb-6 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900">Daftar Penggajian</h2>
                    <p class="mt-1 text-sm text-slate-500">Riwayat payroll dengan periode terbaru di atas.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">NIK</th>
                            <th class="px-4 py-3 text-left font-semibold">Nama</th>
                            <th class="px-4 py-3 text-left font-semibold">Periode</th>
                            <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                            <th class="px-4 py-3 text-left font-semibold">Gaji Pokok</th>
                            <th class="px-4 py-3 text-left font-semibold">Tunjangan</th>
                            <th class="px-4 py-3 text-left font-semibold">Gaji Bersih</th>
                            <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="px-4 py-4"><?= htmlspecialchars($row['nik']) ?></td>
                                <td class="px-4 py-4"><?= htmlspecialchars($row['nama']) ?></td>
                                <td class="px-4 py-4"><?= htmlspecialchars(formatPeriode($row['periode'])) ?></td>
                                <td class="px-4 py-4"><?= htmlspecialchars($row['tanggal']) ?></td>
                                <td class="px-4 py-4"><?= formatRp($row['gaji_pokok']) ?></td>
                                <td class="px-4 py-4"><?= formatRp($row['tunjangan']) ?></td>
                                <td class="px-4 py-4"><?= formatRp($row['gaji_bersih']) ?></td>
                                <td class="px-4 py-4 space-x-2">
                                    <a class="inline-flex rounded-2xl bg-sky-600 px-3 py-2 text-white transition hover:bg-sky-700" href="slip.php?id=<?= $row['id'] ?>">Slip</a>
                                    <a class="inline-flex rounded-2xl bg-rose-600 px-3 py-2 text-white transition hover:bg-rose-700" href="penggajian.php?aksi=hapus&id=<?= $row['id'] ?>" onclick="return confirm('Hapus transaksi?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php if ($totalPages > 1): ?>
                    <!-- PAGINATION UI: tampilkan kontrol nomor halaman dan tombol prev/next -->
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                        <div>Menampilkan halaman <?= $page ?> dari <?= $totalPages ?> (<?= $totalRows ?> transaksi)</div>
                        <nav class="flex flex-wrap items-center gap-2" aria-label="Pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?>" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-slate-700 transition hover:bg-slate-100">Sebelumnya</a>
                            <?php endif; ?>
                            <?php foreach ($pageLinks as $pageNumber): ?>
                                <a href="?page=<?= $pageNumber ?>" class="rounded-full px-4 py-2 transition <?= $pageNumber === $page ? 'bg-sky-600 text-white' : 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-100' ?>"><?= $pageNumber ?></a>
                            <?php endforeach; ?>
                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?= $page + 1 ?>" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-slate-700 transition hover:bg-slate-100">Berikutnya</a>
                            <?php endif; ?>
                        </nav>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>
<script>
const searchInput = document.getElementById('employeeSearch');
const resultsPanel = document.getElementById('searchResults');
const hiddenKaryawanId = document.getElementById('karyawanId');
const potonganRaw = document.getElementById('potonganRaw');
const fields = {
    nik: document.getElementById('nik'),
    nama: document.getElementById('nama'),
    jabatan: document.getElementById('jabatan'),
    statusKeluarga: document.getElementById('statusKeluarga'),
    pendidikan: document.getElementById('pendidikan'),
    gajiPokok: document.getElementById('gajiPokok'),
    tunjangan: document.getElementById('tunjangan'),
    gajiBersih: document.getElementById('gajiBersih'),
    potonganDisplay: document.getElementById('potonganDisplay')
};

function formatRp(value) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
}

function parseNumber(value) {
    return Number(String(value).replace(/[^0-9]/g, '')) || 0;
}

function debounce(fn, delay) {
    let timeout;
    return (...args) => {
        clearTimeout(timeout);
        timeout = setTimeout(() => fn(...args), delay);
    };
}

function clearSelection() {
    hiddenKaryawanId.value = '';
    fields.nik.value = '';
    fields.nama.value = '';
    fields.jabatan.value = '';
    fields.statusKeluarga.value = '';
    fields.pendidikan.value = '';
    fields.gajiPokok.value = '';
    fields.tunjangan.value = '';
    fields.gajiBersih.value = '';
    fields.potonganDisplay.value = '';
    potonganRaw.value = 0;
}

function updateTotals() {
    const gp = parseNumber(fields.gajiPokok.value);
    const tj = parseNumber(fields.tunjangan.value);
    const pot = parseNumber(fields.potonganDisplay.value);
    const total = Math.max(0, gp + tj - pot);
    fields.gajiBersih.value = total ? formatRp(total) : '';
    potonganRaw.value = pot;
}

function renderResults(items) {
    if (!items.length) {
        resultsPanel.innerHTML = '<li class="search-item cursor-default px-4 py-3 text-slate-500">Tidak ada karyawan ditemukan.</li>';
        resultsPanel.classList.remove('hidden');
        return;
    }

    resultsPanel.innerHTML = items.map(item => `
        <li class="search-item cursor-pointer px-4 py-3 text-slate-900 hover:bg-slate-100" data-id="${item.id}" data-nik="${item.nik}" data-nama="${item.nama}" data-jabatan="${item.jabatan}" data-status="${item.status_keluarga}" data-pendidikan="${item.pendidikan}" data-gaji="${item.gaji_pokok}" data-jk="${item.jk}">
            <div class="font-semibold">${item.nik} • ${item.nama}</div>
            <div class="text-xs text-slate-500">${item.jabatan} · ${item.status_keluarga} · ${item.pendidikan}</div>
        </li>
    `).join('');
    resultsPanel.classList.remove('hidden');
}

async function loadEmployees(query) {
    if (query.length < 2) {
        resultsPanel.classList.add('hidden');
        clearSelection();
        return;
    }

    const response = await fetch(`search_karyawan.php?q=${encodeURIComponent(query)}`);
    if (!response.ok) {
        const errorText = response.status === 401
            ? 'Login diperlukan untuk mencari karyawan.'
            : 'Gagal mengambil data karyawan.';
        resultsPanel.innerHTML = `<li class="search-item cursor-default px-4 py-3 text-slate-500">${errorText}</li>`;
        resultsPanel.classList.remove('hidden');
        return;
    }

    const data = await response.json();
    if (!Array.isArray(data) || data.length === 0) {
        resultsPanel.innerHTML = '<li class="search-item cursor-default px-4 py-3 text-slate-500">Tidak ada karyawan ditemukan.</li>';
        resultsPanel.classList.remove('hidden');
        return;
    }

    renderResults(data);
}

searchInput.addEventListener('input', debounce(event => {
    const value = event.target.value.trim();
    loadEmployees(value);
}, 250));

resultsPanel.addEventListener('click', event => {
    const item = event.target.closest('li[data-id]');
    if (!item) return;

    hiddenKaryawanId.value = item.dataset.id;
    fields.nik.value = item.dataset.nik;
    fields.nama.value = item.dataset.nama;
    fields.jabatan.value = item.dataset.jabatan || 'N/A';
    fields.statusKeluarga.value = item.dataset.status || 'N/A';
    fields.pendidikan.value = item.dataset.pendidikan || 'N/A';
    fields.gajiPokok.value = item.dataset.gaji ? formatRp(Number(item.dataset.gaji)) : '';

    const gaji = Number(item.dataset.gaji) || 0;
    const tj = item.dataset.jk === 'LK' ? Math.round(gaji * 0.2) : Math.round(gaji * 0.1);
    fields.tunjangan.value = gaji ? formatRp(tj) : '';

    resultsPanel.classList.add('hidden');
    fields.potonganDisplay.value = '';
    potonganRaw.value = 0;
    updateTotals();
    searchInput.value = `${item.dataset.nik} - ${item.dataset.nama}`;
});

const form = document.getElementById('formPenggajian');
form.addEventListener('submit', event => {
    if (!hiddenKaryawanId.value) {
        event.preventDefault();
        alert('Pilih karyawan terlebih dahulu dari hasil pencarian.');
        searchInput.focus();
    }
});

fields.potonganDisplay.addEventListener('input', event => {
    const raw = parseNumber(event.target.value);
    event.target.value = raw ? formatRp(raw) : '';
    updateTotals();
});

window.addEventListener('click', event => {
    if (!event.target.closest('#searchResults') && !event.target.closest('#employeeSearch')) {
        resultsPanel.classList.add('hidden');
    }
});
</script>
</body>
</html>