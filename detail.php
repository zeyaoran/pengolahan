<?php
// ===== detail.php : menampilkan detail satu siswa berdasarkan ID di URL =====

require_once __DIR__ . '/includes/fungsi.php';

$judulHalaman = 'Detail Nilai Siswa';
$idSiswa      = ambilInput($_GET, 'id');
$siswa        = cariSiswa($idSiswa);

require __DIR__ . '/includes/header.php';
?>

<section class="kartu">
    <h3>Detail Nilai Siswa</h3>

    <?php if ($siswa === null): ?>
        <!-- ID tidak ditemukan -->
        <div class="pesan pesan-error"><p>Data siswa tidak ditemukan.</p></div>
    <?php else: ?>
        <div class="tabel-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Matematika</th>
                        <th>Bahasa</th>
                        <th>IPA</th>
                        <th>Total</th>
                        <th>Rata-rata</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= e($siswa['nama']) ?></td>
                        <td><?= e($siswa['matematika']) ?></td>
                        <td><?= e($siswa['bahasa']) ?></td>
                        <td><?= e($siswa['ipa']) ?></td>
                        <td><?= e($siswa['total']) ?></td>
                        <td><?= e(formatRataRata($siswa['rata_rata'])) ?></td>
                        <td><span class="badge <?= e(kelasKeterangan($siswa['keterangan'])) ?>"><?= e($siswa['keterangan']) ?></span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Tombol kembali -->
    <p><a class="btn btn-kembali" href="index.php">&laquo; Kembali</a></p>
</section>

<?php
require __DIR__ . '/includes/footer.php';
