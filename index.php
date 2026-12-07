<?php
// ===== index.php : halaman utama (form, tabel nilai, statistik, reset) =====

require_once __DIR__ . '/includes/fungsi.php';

// Data yang akan ditampilkan
$judulHalaman = 'Daftar Nilai Siswa';
muatDataAwal();
$daftarSiswa  = ambilSemuaSiswa();
$statistik    = hitungStatistik($daftarSiswa);
$pesan        = ambilPesan();
$inputLama    = ambilInputLama();

require __DIR__ . '/includes/header.php';
?>

<!-- Pesan sukses / error -->
<?php if ($pesan !== null): ?>
    <div class="pesan pesan-<?= e($pesan['jenis']) ?>">
        <?php foreach ($pesan['isi'] as $kalimat): ?>
            <p><?= e($kalimat) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Form input siswa -->
<section class="kartu kartu-form">
    <h3>Input Nilai Siswa</h3>
    <form action="process.php" method="post" class="form-input">
        <input type="hidden" name="aksi" value="tambah">

        <label for="nama">Nama Siswa</label>
        <input type="text" id="nama" name="nama" maxlength="100" required
               placeholder="Masukkan nama siswa"
               value="<?= e($inputLama['nama'] ?? '') ?>">

        <?php foreach (MAPEL as $kunci => $label): ?>
            <label for="<?= e($kunci) ?>">Nilai <?= e($label) ?></label>
            <input type="number" id="<?= e($kunci) ?>" name="<?= e($kunci) ?>"
                   min="0" max="100" step="0.01" required
                   placeholder="0 - 100"
                   value="<?= e($inputLama[$kunci] ?? '') ?>">
        <?php endforeach; ?>

        <button type="submit" class="btn btn-tambah">Tambah Data</button>
    </form>
</section>

<!-- Tabel daftar nilai -->
<section class="kartu">
    <h3>Daftar Nilai Siswa</h3>
    <div class="tabel-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Matematika</th>
                    <th>Bahasa</th>
                    <th>IPA</th>
                    <th>Total</th>
                    <th>Rata-rata</th>
                    <th>Keterangan</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($daftarSiswa) === 0): ?>
                    <!-- Tampilan saat data kosong -->
                    <tr>
                        <td colspan="9" class="kosong">Belum ada data siswa.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarSiswa as $urutan => $siswa): ?>
                        <tr>
                            <td><?= $urutan + 1 ?></td>
                            <td><?= e($siswa['nama']) ?></td>
                            <td><?= e($siswa['matematika']) ?></td>
                            <td><?= e($siswa['bahasa']) ?></td>
                            <td><?= e($siswa['ipa']) ?></td>
                            <td><?= e($siswa['total']) ?></td>
                            <td><?= e(formatRataRata($siswa['rata_rata'])) ?></td>
                            <td><span class="badge <?= e(kelasKeterangan($siswa['keterangan'])) ?>"><?= e($siswa['keterangan']) ?></span></td>
                            <td><a class="btn btn-detail" href="detail.php?id=<?= e(urlencode($siswa['id'])) ?>">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Statistik nilai -->
<section class="statistik">
    <div class="kotak-statistik tinggi">
        <span>Rata-rata Tertinggi</span>
        <strong><?= $statistik['jumlah'] > 0 ? e(formatRataRata($statistik['tertinggi'])) : '-' ?></strong>
    </div>
    <div class="kotak-statistik rendah">
        <span>Rata-rata Terendah</span>
        <strong><?= $statistik['jumlah'] > 0 ? e(formatRataRata($statistik['terendah'])) : '-' ?></strong>
    </div>
    <div class="kotak-statistik total">
        <span>Total Nilai Siswa (<?= e($statistik['jumlah']) ?> siswa)</span>
        <strong><?= e($statistik['total_nilai']) ?></strong>
    </div>
</section>

<!-- Tombol reset (ada konfirmasi lewat JavaScript) -->
<?php if (count($daftarSiswa) > 0): ?>
    <form action="process.php" method="post" class="form-reset" data-konfirmasi="Yakin ingin menghapus seluruh data siswa?">
        <input type="hidden" name="aksi" value="reset">
        <button type="submit" class="btn btn-reset">Reset Data</button>
    </form>
<?php endif; ?>

<?php
require __DIR__ . '/includes/footer.php';