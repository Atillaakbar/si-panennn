<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($judul); ?></title>
    <style>
        body { font-family: sans-serif; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; }
        .table th { background-color: #f2f2f2; text-align: left; }
        h2, h4 { text-align: center; }
    </style>
</head>
<body>
    <h2><?= esc($judul); ?></h2>
    <h4>Periode: <?= esc($periode); ?></h4>
    <hr>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Panen</th>
                <th>Komoditas</th>
                <th>Jumlah (Ton)</th>
                <th>Lokasi</th>
                <th>Pengguna</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)) : ?>
                <tr>
                    <td colspan="6" style="text-align:center;">Tidak ada data pada periode ini.</td>
                </tr>
            <?php else: ?>
                <?php $i = 1; foreach ($laporan as $item) : ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= date('d M Y', strtotime($item['tanggal_panen'])); ?></td>
                        <td><?= esc($item['komoditas']); ?></td>
                        <td><?= number_format($item['jumlah'], 2, ',', '.'); ?></td>
                        <td><?= esc($item['lokasi']); ?></td>
                        <td><?= esc($item['nama_lengkap']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

