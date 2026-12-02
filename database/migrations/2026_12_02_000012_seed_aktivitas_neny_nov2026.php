<?php
/**
 * Migration: Import Aktivitas Harian — NENY YULICHA NUR RAHMAWATI
 * NIP 198607072010012035 — Periode November 2026
 *
 * Sumber: rk-198607072010012035-NENY_YULICHA_NUR_RAHMAWATI-02-12-2026-005416.xls
 *
 * Idempotent:
 *  - Menambah master aktivitas & kegiatan TUSI yang belum ada.
 *  - Menghapus baris uji sintetis (UJI TAHAP*) user pada periode ini.
 *  - Menyisipkan 44 aktivitas bila belum ada.
 *
 * Dapat dijalankan lokal maupun di server lewat: php migrate.php
 */

if (!defined('MIGRATION_RUNNER')) {
    exit('Direct access not allowed.');
}

const IMPORT_NIP = '198607072010012035';
const IMPORT_TUSI_KODE = 'RLPM';

// Kode Rencana Aksi -> uraian tugas TUSI
$rencanaAksi = [
    'A' => 'Melakukan penyebarluasan informasi bidang Penyuluhan Kehutanan dengan metode komunikasi langsung kepada perorangan',
    'B' => 'Melakukan tugas lain yang mendukung pelaksanaan tugas unit kerja',
    'C' => 'Melakukan pendampingan pemberdayaan masyarakat melalui peningkatan kapasitas sumber daya manusia sasaran sebagai panitia penyelenggara',
    'D' => 'Melakukan penyusunan laporan pemantauan dan evaluasi Penyuluhan Kehutanan',
    'E' => 'Melakukan penyusunan materi dalam bentuk media cetak terkait program Penyuluhan Kehutanan lingkup provinsi, UPT KLHK, atau UPTD',
    'F' => 'Melakukan penyusunan laporan realisasi produksi hasil hutan kayu',
    'G' => 'Melakukan penyusunan laporan realisasi produksi hasil hutan bukan kayu',
];

// [tanggal, kode rencana aksi, nama aktivitas harian, volume, objek kerja, total_wpt_harapan]
$rows = [
    ['2026-11-02', 'A', 'Melakukan Pendampingan', 2, 'Menyiapkan bahan pameran berupa minuman jahe secang instan produk KTH Rimba Raya Desa Jatigreges untuk kegiatan Festival Mangrove di Tanjung Penyu Malang', 120],
    ['2026-11-02', 'A', 'Melakukan Pendampingan', 2, 'Melakukan pendampingan ketua KTH Sumber Hutan Lestari Desa Ngujung dalam pemenuhan berkas pengajuan usulan pengelolaan Perhutanan Sosial', 120],
    ['2026-11-02', 'B', 'Mengikuti rapat koordinasi', 1, 'Mengikuti rapat koordinasi terkait pelaksanaan kegiatan Fasilitasi dan Validasi Kelompok Pengusul Pengelolaan Perhutanan Sosial di Kabupaten Nganjuk bersama tim PKPS Kemenhut', 180],
    ['2026-11-03', 'C', 'Mengikuti rapat koordinasi', 1, 'Mengikuti FGD Fasilitasi dan Validasi Persetujuan Pengelolaan Perhutanan Sosial di KTH Sumber Hutan Lestari Desa Ngujung', 180],
    ['2026-11-03', 'C', 'Melakukan Pendampingan', 4, 'Mengikuti kegiatan fasilitasi dan validasi persetujuan pengelolaan Perhutanan Sosial di KTH Sumber Hutan Lestari Desa Ngujung', 240],
    ['2026-11-04', 'C', 'Mengikuti rapat koordinasi', 1, 'Mengikuti FGD Fasilitasi dan Validasi Persetujuan Pengelolaan Perhutanan Sosial di KTH Sumber Rejeki Desa Sumberagung', 180],
    ['2026-11-04', 'C', 'Melakukan Pendampingan', 4, 'Mengikuti kegiatan fasilitasi dan validasi persetujuan pengelolaan Perhutanan Sosial di KTH Sumber Rejeki Desa Sumberagung', 240],
    ['2026-11-05', 'C', 'Melakukan Pendampingan', 4, 'Mengikuti kegiatan fasilitasi dan validasi persetujuan pengelolaan Perhutanan Sosial di KTH Agro Sumber Wana Lestari Desa Senggowar', 240],
    ['2026-11-05', 'C', 'Mengikuti rapat koordinasi', 1, 'Mengikuti FGD Fasilitasi dan Validasi Persetujuan Pengelolaan Perhutanan Sosial di KTH Agro Sumber Wana Lestari Desa Senggowar', 180],
    ['2026-11-06', 'C', 'Mengikuti rapat koordinasi', 1, 'Mengikuti FGD Fasilitasi dan Validasi Persetujuan Pengelolaan Perhutanan Sosial di KTH Jati Mulyo dan KTH Makmur Abadi Desa Duren', 180],
    ['2026-11-06', 'C', 'Melakukan Pendampingan', 5, 'Mengikuti kegiatan fasilitasi dan validasi persetujuan pengelolaan Perhutanan Sosial di KTH Jati Mulyo dan KTH Makmur Abadi Desa Duren', 300],
    ['2026-11-07', 'C', 'Mengikuti rapat koordinasi', 1, 'Mengikuti rapat penutupan Fasilitasi dan Validasi Persetujuan Pengelolaan Perhutanan Sosial CDK Wilayah Nganjuk', 180],
    ['2026-11-07', 'D', 'Menyusun Laporan', 1, 'Menyusun laporan hasil kegiatan Fasilitasi dan Validasi Persetujuan Pengelolaan Perhutanan Sosial di Kabupaten Nganjuk', 120],
    ['2026-11-09', 'D', 'Menyusun Laporan', 1, 'Menyusun laporan pendampingan HHBK di KTH Rimba Raya Periode Bulan Oktober 2026', 120],
    ['2026-11-09', 'A', 'Melakukan Pendampingan', 3, 'Melakukan pendampingan KTH Lestari Ngroto dalam pemenuhan kelengkapan berkas pertanggungjawaban KBR Tahun 2026', 180],
    ['2026-11-10', 'D', 'Menyusun Laporan', 2, 'Menyusun laporan pendampingan kegiatan Kebun Bibit Rakyat (KBR) Bulan Oktober dan Bulan November Tahun 2026', 240],
    ['2026-11-10', 'D', 'Menyusun Laporan', 2, 'Melakukan pendampingan ke KTH Lestari Ngroto terkait penyusunan laporan kegiatan kelompok pelaksana pembuatan KBR Tahun 2026 Bulan Oktober dan Bulan November 2026', 240],
    ['2026-11-11', 'D', 'Menyusun Laporan', 1, 'Menyusun laporan hasil monitoring kegiatan KBR Tahun 2026 di KTH Lestari Ngroto Desa Margopatut dan KTH Sumber Pangan Desa Ngliman', 120],
    ['2026-11-11', 'A', 'Melakukan monitoring', 2, 'Melakukan monitoring kegiatan KBR Tahun 2026 di KTH Lestari Ngroto Desa Margopatut bersama Tim BPDAS Brantas Sampean', 180],
    ['2026-11-11', 'A', 'Melakukan monitoring', 2, 'Melakukan monitoring kegiatan KBR Tahun 2026 di KTH Sumber Pangan Desa Ngliman bersama Tim BPDAS Brantas Sampean', 180],
    ['2026-11-12', 'B', 'Menghadiri Acara Ceremonial', 1, 'Mengikuti praktek pengambilan geotagging tanaman pada kegiatan FAPE PS di Gapoktanhut Alam Ngudiharjo', 120],
    ['2026-11-12', 'B', 'Menghadiri Acara Ceremonial', 2, 'Mengikuti bimbingan teknis pengambilan geotagging tanaman pada kegiatan FAPE PS di Gapoktanhut Alam Ngudiharjo', 240],
    ['2026-11-13', 'C', 'Menyusun Laporan', 1, 'Menyusun laporan hasil kegiatan fasilitasi dan validasi persetujuan pengelolaan Perhutanan Sosial di Kabupaten Nganjuk', 120],
    ['2026-11-16', 'A', 'Melakukan Pendampingan', 3, 'Melakukan diskusi dengan KTH Jati Mulyo terkait penguatan kelembagaan KTH dan rencana tindak lanjut usulan pengelolaan persetujuan Perhutanan Sosial', 180],
    ['2026-11-17', 'E', 'Menyiapkan bahan kerja', 1, 'Menyiapkan bahan untuk penyusunan materi penyuluhan kehutanan dalam bentuk leaflet dan bahan postingan media sosial', 60],
    ['2026-11-17', 'E', 'Menyiapkan materi atau bahan ajar', 1, 'Menyusun materi penyuluhan kehutanan dalam bentuk leaflet dan bahan postingan media sosial', 120],
    ['2026-11-18', 'D', 'Menyusun Laporan', 1, 'Menyusun laporan pendampingan kegiatan pembuatan KBR di KTH Lestari Ngroto periode Bulan November 2026', 120],
    ['2026-11-18', 'A', 'Melakukan Pendampingan', 2, 'Melakukan pendampingan ke KTH Lestari Ngroto dalam penyusunan laporan kegiatan kelompok pengelola KBR periose Bulan Oktober dan Bulan November 2026', 120],
    ['2026-11-19', 'B', 'Menghadiri Acara Ceremonial', 3, 'Mengikuti rangkaian acara pembinaan ASN Dinas Kehutanan Provinsi Jawa Timur di Aone Trawas Mojokerto', 360],
    ['2026-11-20', 'B', 'Menghadiri Acara Ceremonial', 3, 'Mengikuti rangkaian acara pembinaan ASN Dinas Kehutanan Provinsi Jawa Timur di Aone Trawas Mojokerto', 360],
    ['2026-11-23', 'B', 'Melakukan koordinasi dengan Pusat dan Kab/Kota', 1, 'Melakukan koordinasi dengan BPDAS Brantas Sampean terkait kelengkapan berkas laporan pertanggungjawaban kegiatan KBR Tahun 2026 di KTH Lestari Ngroto', 120],
    ['2026-11-23', 'B', 'Mengikuti rapat teknis', 1, 'Mengikuti rapat evaluasi progres pekerjaan dan persiapan penyaluran dana tahap III kegiatan KBR Tahun 2026 di BPDAS Brantas Sampean', 180],
    ['2026-11-24', 'F', 'Menyiapkan bahan kerja', 1, 'Mengumpulkan bahan untuk pelaporan produksi HHK di wilayah kerja (Kecamatan Bagor, Kecamatan Gondang, Kecamatan Tanjunganom, Kecamatan Pace dan Kecamatan Ngetos) periode Bulan November 2026', 60],
    ['2026-11-24', 'F', 'Menyusun Laporan', 1, 'Menyusun laporan produksi HHK di wilayah kerja (Kecamatan Bagor, Kecamatan Gondang, Kecamatan Tanjunganom, Kecamatan Pace dan Kecamatan Ngetos) periode Bulan November 2026', 120],
    ['2026-11-25', 'G', 'Menyiapkan bahan kerja', 1, 'Mengumpulkan bahan untuk pelaporan produksi HHBK dan AUK di wilayah kerja (Kecamatan Bagor, Kecamatan Gondang, Kecamatan Tanjunganom, Kecamatan Pace dan Kecamatan Ngetos) periode Bulan November 2026', 60],
    ['2026-11-25', 'G', 'Menyusun Laporan', 1, 'Menyusun laporan produksi HHBK dan AUK di wilayah kerja (Kecamatan Bagor, Kecamatan Gondang, Kecamatan Tanjunganom, Kecamatan Pace dan Kecamatan Ngetos) periode Bulan November 2026', 120],
    ['2026-11-26', 'A', 'Melakukan monitoring', 1, 'Melakukan monitoring pemenuhan jumlah bibit KBR di KTH Lestari Ngroto Desa Margopatut', 90],
    ['2026-11-26', 'A', 'Melakukan Pendampingan', 3, 'Melakukan koordinasi terkait persiapan acara penanaman simbolis kegiatan FAPE PS dan HMPI Kab. Nganjuk di Gapoktanhut Alam Ngudiharjo Desa Sudimoroharjo Kec. Wilangan', 180],
    ['2026-11-27', 'D', 'Menyusun Laporan', 1, 'Menyusun laporan NTE Periode Bulan November 2026', 120],
    ['2026-11-27', 'D', 'Menyusun Laporan', 1, 'Menyusun laporan hasil kegiatan anjangsana perorangan ke Ketua KTH Lestari Ngroto terkait pemenuhan target jumlah bibit KBR Tahun 2026', 120],
    ['2026-11-28', 'B', 'Menghadiri Acara Ceremonial', 2, 'Mengikuti rangkaian acara Pemulihan Ekosistem bersama Wakil Gubernur Jatim dalam rangka peringatan Hari Menanam Pohon Indonesia Tingkat Provinsi Jawa Timur di Kediri', 240],
    ['2026-11-30', 'B', 'Mengikuti rapat teknis', 1, 'Mengikuti rapat koordinasi pembangunan kehutanan CDK Wilayah Nganjuk', 180],
    ['2026-11-30', 'D', 'Menyusun Laporan', 1, 'Menyusun laporan penyuluhan kehutanan Periode Bulan November 2026', 120],
    ['2026-11-30', 'D', 'Menyusun Laporan', 1, 'Menyusun laporan BOP Penyuluhan Kehutanan Periode Bulan November 2026', 120],
];

// 1. User target (resolusi via NIP, bukan id hardcode)
$stmt = $pdo->prepare("SELECT id, nama FROM users WHERE nip = ? LIMIT 1");
$stmt->execute([IMPORT_NIP]);
$user = $stmt->fetch();
if (!$user) {
    throw new RuntimeException("User NIP " . IMPORT_NIP . " tidak ditemukan. Import dibatalkan.");
}
$userId = (int)$user['id'];
echo "  User: #{$userId} {$user['nama']}\n";

// 2. TUSI
$stmt = $pdo->prepare("SELECT id FROM m_tusi WHERE kode = ? LIMIT 1");
$stmt->execute([IMPORT_TUSI_KODE]);
$tusiId = $stmt->fetchColumn();
if (!$tusiId) {
    throw new RuntimeException("TUSI kode " . IMPORT_TUSI_KODE . " tidak ditemukan. Import dibatalkan.");
}
$tusiId = (int)$tusiId;

// 3. Master aktivitas harian yang dibutuhkan
$stmtFindAct = $pdo->prepare("SELECT id FROM m_aktivitas_harian WHERE nama_aktivitas = ? LIMIT 1");
$stmtInsAct  = $pdo->prepare("INSERT INTO m_aktivitas_harian (nama_aktivitas, satuan, wpt_menit, deskripsi, objek_kerja) VALUES (?, ?, ?, ?, ?)");
$stmtFindAct->execute(['Menyiapkan materi atau bahan ajar']);
if (!$stmtFindAct->fetchColumn()) {
    $stmtInsAct->execute([
        'Menyiapkan materi atau bahan ajar', 'Materi', 120,
        'Menyusun materi ajar secara sistematis dan sesuai ketentuan', 'Materi/bahan ajar',
    ]);
    echo "  Master aktivitas ditambahkan: Menyiapkan materi atau bahan ajar\n";
}

// 4. Kegiatan TUSI per Rencana Aksi
$stmtFindKt = $pdo->prepare("SELECT id FROM m_kegiatan_tusi WHERE tusi_id = ? AND uraian_tugas = ? LIMIT 1");
$stmtInsKt  = $pdo->prepare("INSERT INTO m_kegiatan_tusi (tusi_id, uraian_tugas, substansi_materi, aktif) VALUES (?, ?, NULL, 1)");
$ktIdByCode = [];
foreach ($rencanaAksi as $code => $uraian) {
    $stmtFindKt->execute([$tusiId, $uraian]);
    $ktId = $stmtFindKt->fetchColumn();
    if (!$ktId) {
        $stmtInsKt->execute([$tusiId, $uraian]);
        $ktId = $pdo->lastInsertId();
        echo "  Kegiatan TUSI [{$code}] ditambahkan\n";
    }
    $ktIdByCode[$code] = (int)$ktId;
}

// 5. Resolusi nama aktivitas -> id + wpt
$actInfo = [];
$stmtAct = $pdo->prepare("SELECT id, wpt_menit FROM m_aktivitas_harian WHERE nama_aktivitas = ? LIMIT 1");
foreach ($rows as $r) {
    $name = $r[2];
    if (!isset($actInfo[$name])) {
        $stmtAct->execute([$name]);
        $act = $stmtAct->fetch();
        if (!$act) {
            throw new RuntimeException("Aktivitas harian tidak ditemukan: {$name}");
        }
        $actInfo[$name] = [(int)$act['id'], (int)$act['wpt_menit']];
    }
}

// 6. Hapus baris uji sintetis pada periode ini (jika ada)
$stmtDel = $pdo->prepare(
    "DELETE FROM kegiatan
     WHERE user_id = ? AND tanggal BETWEEN '2026-11-01' AND '2026-11-30'
       AND uraian_kegiatan LIKE 'UJI TAHAP%'"
);
$stmtDel->execute([$userId]);
if ($stmtDel->rowCount()) {
    echo "  Baris uji sintetis dihapus: " . $stmtDel->rowCount() . "\n";
}

// 7. Sisipkan aktivitas (idempotent)
$stmtExists = $pdo->prepare(
    "SELECT id FROM kegiatan
     WHERE user_id = ? AND tanggal = ? AND aktivitas_harian_id = ?
       AND volume = ? AND uraian_kegiatan = ? AND substansi_materi = ? LIMIT 1"
);
$stmtIns = $pdo->prepare(
    "INSERT INTO kegiatan
     (user_id, tanggal, tusi_id, kegiatan_tusi_id, aktivitas_harian_id, volume, durasi_menit,
      uraian_kegiatan, detail_kegiatan, substansi_materi, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'submitted')"
);

$inserted = 0;
$skipped  = 0;
$totalWpt = 0;
foreach ($rows as $idx => $r) {
    [$tanggal, $code, $actName, $volume, $objek, $expectedTotal] = $r;
    [$actId, $wpt] = $actInfo[$actName];
    $uraian = $rencanaAksi[$code];
    $durasi = $wpt * $volume;

    if ($durasi !== $expectedTotal) {
        throw new RuntimeException("Total WPT tidak sesuai baris #" . ($idx + 1) . ": {$durasi} vs {$expectedTotal}");
    }
    $totalWpt += $durasi;

    $stmtExists->execute([$userId, $tanggal, $actId, $volume, $uraian, $objek]);
    if ($stmtExists->fetchColumn()) {
        $skipped++;
        continue;
    }

    $stmtIns->execute([
        $userId, $tanggal, $tusiId, $ktIdByCode[$code], $actId, $volume, $durasi,
        $uraian, $objek, $objek,
    ]);
    $inserted++;
}

echo "  Aktivitas disisipkan: {$inserted}, dilewati (sudah ada): {$skipped}. "
   . "Total WPT: {$totalWpt} menit (" . round($totalWpt / 60, 1) . " jam).\n";
