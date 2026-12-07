<?php
// ===== process.php : memproses Tambah Data & Reset, lalu redirect ke index.php =====

require_once __DIR__ . '/includes/fungsi.php';

// Hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    alihkan('index.php');
}

$aksi = ambilInput($_POST, 'aksi');

// Aksi tambah data
if ($aksi === 'tambah') {
    $daftarError = validasiInput($_POST);

    if (count($daftarError) > 0) {
        // Gagal: simpan pesan error dan input lama
        setPesan('error', $daftarError);
        $_SESSION['input_lama'] = [
            'nama'       => ambilInput($_POST, 'nama'),
            'matematika' => ambilInput($_POST, 'matematika'),
            'bahasa'     => ambilInput($_POST, 'bahasa'),
            'ipa'        => ambilInput($_POST, 'ipa'),
        ];
    } else {
        // Berhasil: simpan siswa baru
        tambahSiswa($_POST);
        setPesan('sukses', ['Data siswa berhasil ditambahkan.']);
    }
}

// Aksi reset data
if ($aksi === 'reset') {
    hapusSemuaSiswa();
    setPesan('sukses', ['Seluruh data siswa berhasil dihapus.']);
}

// Kembali ke halaman utama (mencegah data ganda saat refresh)
alihkan('index.php');
