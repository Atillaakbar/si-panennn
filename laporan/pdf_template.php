<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Panen</title>
    <style>
        /* Gaya dasar untuk dokumen PDF */
        body { 
            font-family: 'Helvetica', sans-serif; 
            font-size: 12px;
        }
        .report-header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #000; 
            padding-bottom: 10px; 
        }
        .report-header h3, .report-header h5 {
            margin: 0;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
        }
        th { 
            background-color: #f2f2f2; 
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="report-header">
        <h3>Laporan Data Hasil Panen</h3>
        <h5>Periode: <?= date('d M Y', strtotime($tanggal_mulai)) ?> s/d <?= date('d M Y', strtotime($tanggal_selesai)) ?></h5>
    </div>
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Komoditas</th>
                <th>Jumlah (Ton)</th>
                <th>Tanggal Panen</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan_data)) : ?>
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data pada periode yang dipilih.</td>
                </tr>
            <?php else : ?>
                <?php $no = 1; ?>
                <?php foreach ($laporan_data as $item) : ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= esc($item['komoditas']) ?></td>
                        <td class="text-center"><?= esc($item['jumlah']) ?></td>
                        <td class="text-center"><?= date('d M Y', strtotime($item['tanggal_panen'])) ?></td>
                        <td><?= esc($item['lokasi']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

