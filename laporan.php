<?php
date_default_timezone_set("Asia/Jakarta");

// Fungsi untuk ubah nama hari ke Bahasa Indonesia
function ubahHariKeIndonesia($hariInggris) {
    $map = [
        'Sunday'    => 'Minggu',
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu'
    ];
    return $map[$hariInggris] ?? $hariInggris;
}

$bulan = $_GET['bulan'] ?? date("Y-m");
$rows = [];

// Baca file CSV
if (file_exists("database.csv")) {
    $file = fopen("database.csv", "r");
    while (($data = fgetcsv($file)) !== FALSE) {
        $rows[] = $data;
    }
    fclose($file);
}

// Filter berdasarkan bulan
$dataTersaring = array_filter($rows, function ($row) use ($bulan) {
    return isset($row[0]) && date("Y-m", strtotime($row[0])) === $bulan;
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Presensi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        th, td {
            font-size: 13px;
            white-space: nowrap;
        }
        .form-section {
            background: #fff;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .table-responsive {
            background: #fff;
            border-radius: 0.5rem;
            padding: 1rem;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
    </style>
    <style>
@media print {
    .no-print {
        display: none !important;
    }
}
</style>

</head>
<body>
<div class="container py-4">
    <h5 class="text-center mb-4">📋 Laporan Presensi Karyawan Per-Bulan</h5>

    <form method="get" class="form-section">
        <div class="row g-2">
            <div class="col-12 col-md-4">
                <label for="bulan" class="form-label">Pilih Bulan</label>
                <input type="month" name="bulan" id="bulan" class="form-control" value="<?= htmlspecialchars($bulan) ?>">
            </div>
            <div class="col-12 col-md-8 d-flex flex-column flex-md-row align-items-md-end gap-2 mt-2 mt-md-0">
                <button type="submit" class="btn btn-primary w-100 w-md-auto no-print">Tampilkan</button>
                <button type="button" class="btn btn-success w-100 w-md-auto no-print" onclick="exportCSV()">Ekspor CSV</button>
                <button type="button" class="btn btn-secondary w-100 w-md-auto no-print" onclick="window.print()">Cetak</button>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm">
            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Nama</th>
                    <th>Datang</th>
                    <th>Pulang</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (count($dataTersaring) > 0) {
                    $no = 1;
                    foreach ($dataTersaring as $row) {
                        echo "<tr>";
                        echo "<td class='text-center'>{$no}</td>";
                        echo "<td>" . htmlspecialchars($row[0]) . "</td>";
                        echo "<td>" . htmlspecialchars(ubahHariKeIndonesia($row[1])) . "</td>";
                        echo "<td>" . htmlspecialchars($row[2]) . "</td>";
                        echo "<td>" . htmlspecialchars($row[3]) . "</td>";
                        echo "<td>" . htmlspecialchars($row[4]) . "</td>";
                        echo "</tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>Tidak ada data untuk bulan ini.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Ekspor CSV -->
<script>
function exportCSV() {
    const rows = [["No", "Tanggal", "Hari", "Nama", "Datang", "Pulang"]];
    const tableRows = document.querySelectorAll("table tbody tr");

    tableRows.forEach((tr) => {
        const cols = tr.querySelectorAll("td");
        if (cols.length === 6) {
            rows.push(Array.from(cols).map(td => td.innerText));
        }
    });

    let csvContent = rows.map(e => `"${e.join('","')}"`).join("\n");
    const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
    const url = URL.createObjectURL(blob);

    const link = document.createElement("a");
    link.setAttribute("href", url);
    link.setAttribute("download", "laporan_presensi_<?= $bulan ?>.csv");
    link.style.display = "none";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

</body>
</html>
