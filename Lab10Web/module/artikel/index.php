<?php
$db = new Database();
$daftarArtikel = $db->getAllArtikel();
?>

<div class="card">
    <div class="card-header-flex">
        <div>
            <h2>Daftar Artikel</h2>
            <p class="subtitle">Modul CRUD dari Praktikum 10 yang terintegrasi dengan autentikasi Praktikum 11.</p>
        </div>
        <?php if (Auth::check()): ?>
            <a class="btn btn-primary" href="<?= BASE_URL ?>/artikel/tambah">+ Tambah Artikel</a>
        <?php endif; ?>
    </div>

    <?php if (!Auth::check()): ?>
        <div class="alert alert-info">
            Anda sedang melihat halaman publik. <a href="<?= BASE_URL ?>/auth/login">Login</a> untuk menambah, mengubah, atau menghapus artikel.
        </div>
    <?php endif; ?>

    <?php if (empty($daftarArtikel)): ?>
        <p>Belum ada artikel tersimpan.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Judul</th>
                    <th>Ringkasan</th>
                    <th>Penulis</th>
                    <?php if (Auth::check()): ?>
                        <th style="width: 150px;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarArtikel as $index => $row): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><strong><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></strong></td>
                        <td><?= htmlspecialchars(mb_strimwidth($row["isi"], 0, 120, "..."), ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($row["penulis"], ENT_QUOTES, "UTF-8") ?></td>
                        <?php if (Auth::check()): ?>
                            <td>
                                <a class="btn btn-sm btn-secondary" href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int) $row["id"] ?>">Ubah</a>
                                <a class="btn btn-sm btn-danger" href="<?= BASE_URL ?>/artikel/hapus?id=<?= (int) $row["id"] ?>" onclick="return confirm('Yakin ingin menghapus artikel ini?');">Hapus</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
