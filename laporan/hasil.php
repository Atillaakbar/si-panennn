<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Panen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- 1. Memuat library Chart.js dari CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
        .report-header {
            text-align: center;
            margin-bottom: 2rem;
            border-bottom: 3px solid #000;
            padding-bottom: 1rem;
        }
    </style>
</head>
<body>

    <div class="container mt-4">
        <div class="report-header">
            <h3>Laporan Data Hasil Panen</h3>
            <h5>Periode: <?= date('d M Y', strtotime($tanggal_mulai)) ?> s/d <?= date('d M Y', strtotime($tanggal_selesai)) ?></h5>
        </div>

        <!-- 2. Menampilkan Diagram Statistik (tidak akan ikut tercetak) -->
        <div class="card shadow-sm mb-4 no-print">
            <div class="card-header">
                <h5 class="m-0">Statistik Volume Panen per Komoditas</h5>
            </div>
            <div class="card-body">
                <!-- Ini adalah 'kanvas' HTML tempat diagram akan digambar -->
                <canvas id="myChart"></canvas>
            </div>
        </div>

        <h4 class="mt-5">Rincian Data:</h4>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr>
                        <th class="text-center">No</th>
                        <th>Komoditas</th>
                        <th class="text-center">Jumlah (Ton)</th>
                        <th class="text-center">Tanggal Panen</th>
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
                <tfoot>
                    <tr class="fw-bold table-light">
                        <td colspan="2">Total Data</td>
                        <td class="text-center" colspan="3"><?= $total_records ?> Data</td>
                    </tr>
                    <tr class="fw-bold table-light">
                        <td colspan="2">Total Volume Keseluruhan</td>
                        <td class="text-center" colspan="3"><?= number_format($total_volume, 2) ?> Ton</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-4 no-print">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer"></i> Cetak Halaman Ini
            </button>
        </div>
    </div>

    <!-- 3. Skrip JavaScript untuk menggambar diagram -->
    <script>
        // Mengambil data dari controller PHP dan mengubahnya menjadi format JavaScript
        const labels = <?= json_encode($chartLabels) ?>;
        const dataValues = <?= json_encode($chartValues) ?>;

        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
            type: 'bar', // Tipe diagram: batang
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Volume (Ton)',
                    data: dataValues,
                    backgroundColor: 'rgba(25, 135, 84, 0.6)', // Warna hijau-sukses dengan transparansi
                    borderColor: 'rgba(25, 135, 84, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Total Hasil Panen Berdasarkan Komoditas'
                    }
                }
            }
        });
    </script>

</body>
</html>

