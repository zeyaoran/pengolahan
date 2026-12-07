<?php
// ===== fungsi.php : semua logika program (session, validasi, hitung) =====

// Jalankan session jika belum aktif, agar $_SESSION bisa dipakai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Rata-rata minimal untuk dinyatakan Lulus
const NILAI_KELULUSAN = 70;

// Daftar mapel: kunci = nama input form, isi = label tampilan
const MAPEL = [
    'matematika' => 'Matematika',
    'bahasa'     => 'Bahasa',
    'ipa'        => 'IPA',
];

// ----- Fungsi bantu -----

// Mengamankan teks sebelum ditampilkan di HTML
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Pindah halaman lalu hentikan script
function alihkan($tujuan)
{
    header('Location: ' . $tujuan);
    exit;
}

// Mengambil input berupa teks yang sudah di-trim (kosong jika tidak valid)
function ambilInput(array $sumber, $kunci)
{
    if (!isset($sumber[$kunci]) || !is_string($sumber[$kunci])) {
        return '';
    }
    return trim($sumber[$kunci]);
}

// Mengubah teks nilai menjadi angka desimal (koma dianggap titik: 85,5 -> 85.5)
function ubahKeAngka($nilai)
{
    return (float) str_replace(',', '.', (string) $nilai);
}

// ----- Perhitungan nilai -----

// Total = Matematika + Bahasa + IPA (dibulatkan 2 desimal)
function hitungTotal($matematika, $bahasa, $ipa)
{
    return round($matematika + $bahasa + $ipa, 2);
}

// Rata-rata = Total / 3 (dibulatkan 2 desimal, sama dengan yang ditampilkan)
function hitungRataRata($total)
{
    return round($total / count(MAPEL), 2);
}

// Lulus jika rata-rata >= 70, selain itu Tidak Lulus
function tentukanKeterangan($rataRata)
{
    return $rataRata >= NILAI_KELULUSAN ? 'Lulus' : 'Tidak Lulus';
}

// Rata-rata ditampilkan 2 angka desimal (contoh 84.67)
function formatRataRata($rataRata)
{
    return number_format($rataRata, 2, '.', '');
}

// Nama class CSS untuk warna keterangan (hijau / merah)
function kelasKeterangan($keterangan)
{
    return $keterangan === 'Lulus' ? 'lulus' : 'tidak-lulus';
}

// ----- Validasi input -----

// Mengembalikan daftar pesan error (array kosong = input valid)
function validasiInput(array $input)
{
    $daftarError = [];

    // Nama wajib diisi, maksimal 100 karakter
    $nama = ambilInput($input, 'nama');
    if ($nama === '') {
        $daftarError[] = 'Nama siswa wajib diisi.';
    } elseif (strlen($nama) > 100) {
        $daftarError[] = 'Nama siswa maksimal 100 karakter.';
    }

    // Setiap nilai wajib diisi, berupa angka 0-100 (maksimal 2 desimal)
    foreach (MAPEL as $kunci => $label) {
        $nilai = str_replace(',', '.', ambilInput($input, $kunci));
        if ($nilai === '') {
            $daftarError[] = 'Nilai ' . $label . ' wajib diisi.';
        } elseif (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $nilai)) {
            $daftarError[] = 'Nilai ' . $label . ' harus berupa angka 0-100 (maksimal 2 desimal).';
        } elseif ((float) $nilai > 100) {
            $daftarError[] = 'Nilai ' . $label . ' harus antara 0 sampai 100.';
        }
    }

    return $daftarError;
}

// ----- Pengelolaan data di session -----

// Semua data siswa sebagai array berurutan
function ambilSemuaSiswa()
{
    return array_values($_SESSION['siswa'] ?? []);
}

// Cari satu siswa berdasarkan ID unik (null jika tidak ada)
function cariSiswa($id)
{
    if (!is_string($id)) {
        return null;
    }
    return $_SESSION['siswa'][$id] ?? null;
}

// Hitung nilai lalu simpan siswa baru ke session
function tambahSiswa(array $input)
{
    $matematika = ubahKeAngka($input['matematika']);
    $bahasa     = ubahKeAngka($input['bahasa']);
    $ipa        = ubahKeAngka($input['ipa']);

    $total      = hitungTotal($matematika, $bahasa, $ipa);
    $rataRata   = hitungRataRata($total);
    $keterangan = tentukanKeterangan($rataRata);

    // ID unik acak sebagai kunci data
    $id = bin2hex(random_bytes(6));

    $_SESSION['siswa'][$id] = [
        'id'         => $id,
        'nama'       => ambilInput($input, 'nama'),
        'matematika' => $matematika,
        'bahasa'     => $bahasa,
        'ipa'        => $ipa,
        'total'      => $total,
        'rata_rata'  => $rataRata,
        'keterangan' => $keterangan,
    ];
}

// Hapus seluruh data siswa dari session
function hapusSemuaSiswa()
{
    unset($_SESSION['siswa']);
}

// Mengisi data contoh satu kali per session (tidak terisi lagi setelah Reset)
function muatDataAwal()
{
    if (isset($_SESSION['data_awal_dimuat'])) {
        return;
    }
    $_SESSION['data_awal_dimuat'] = true;

    $dataContoh = [
        ['nama' => 'Regis Adry Floyen',               'matematika' => 88, 'bahasa' => 82, 'ipa' => 79],
        ['nama' => 'Yevgeny Vissarionovich Bogdanov', 'matematika' => 70, 'bahasa' => 70, 'ipa' => 70],
        ['nama' => 'Bobby Fischer',                   'matematika' => 99, 'bahasa' => 72, 'ipa' => 80],
        ['nama' => 'Franz Kafka',                     'matematika' => 45, 'bahasa' => 95, 'ipa' => 50],
    ];

    foreach ($dataContoh as $siswa) {
        tambahSiswa($siswa);
    }
}

// ----- Statistik -----

// Rata-rata tertinggi, terendah, dan total nilai seluruh siswa
function hitungStatistik(array $daftarSiswa)
{
    if (count($daftarSiswa) === 0) {
        return ['jumlah' => 0, 'tertinggi' => null, 'terendah' => null, 'total_nilai' => 0];
    }
    $semuaRataRata = array_column($daftarSiswa, 'rata_rata');
    $semuaTotal    = array_column($daftarSiswa, 'total');
    return [
        'jumlah'      => count($daftarSiswa),
        'tertinggi'   => max($semuaRataRata),
        'terendah'    => min($semuaRataRata),
        'total_nilai' => round(array_sum($semuaTotal), 2),
    ];
}

// ----- Pesan sementara (untuk POST-Redirect-GET) -----

// Simpan pesan agar tampil setelah redirect
function setPesan($jenis, array $isiPesan)
{
    $_SESSION['pesan'] = ['jenis' => $jenis, 'isi' => $isiPesan];
}

// Ambil pesan lalu hapus agar hanya tampil sekali
function ambilPesan()
{
    $pesan = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);
    return $pesan;
}

// Ambil input lama untuk mengisi ulang form saat validasi gagal
function ambilInputLama()
{
    $inputLama = $_SESSION['input_lama'] ?? [];
    unset($_SESSION['input_lama']);
    return $inputLama;
}