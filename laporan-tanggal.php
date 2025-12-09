
<?php
date_default_timezone_set("Asia/Jakarta");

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

// =========================
// Default tanggal
// =========================
$currentMonth = date("n"); // bulan sekarang (1–12)
$currentYear  = date("Y");

// bulan lalu
$prevMonth = $currentMonth == 1 ? 12 : $currentMonth - 1;
$prevYear  = $currentMonth == 1 ? $currentYear - 1 : $currentYear;

// default filter
$defaultMulai   = date("Y-m-d", strtotime("$prevYear-$prevMonth-26"));
$defaultSelesai = date("Y-m-d", strtotime("$currentYear-$currentMonth-25"));

$tanggal_mulai   = $_GET['tanggal_mulai'] ?? $defaultMulai;
$tanggal_selesai = $_GET['tanggal_selesai'] ?? $defaultSelesai;

// date_default_timezone_set("Asia/Jakarta");

// function ubahHariKeIndonesia($hariInggris) {
//     $map = [
//         'Sunday'    => 'Minggu',
//         'Monday'    => 'Senin',
//         'Tuesday'   => 'Selasa',
//         'Wednesday' => 'Rabu',
//         'Thursday'  => 'Kamis',
//         'Friday'    => 'Jumat',
//         'Saturday'  => 'Sabtu'
//     ];
//     return $map[$hariInggris] ?? $hariInggris;
// }

// // Set default tanggal: 26 bulan lalu hingga 25 bulan ini
// $today = date("Y-m-d");
// $currentDay = date("d");
// $currentMonth = date("m");
// $currentYear = date("Y");

// if ($currentDay >= 26) {
//     // Jika hari ini >= 26, maka rentang: 26 bulan ini sampai 25 bulan depan
//     $tanggal_mulai = $_GET['tanggal_mulai'] ?? date("Y-m-26");
//     $nextMonth = date("m") == 12 ? 1 : date("m") + 1;
//     $nextYear = date("m") == 12 ? date("Y") + 1 : date("Y");
//     $tanggal_selesai = $_GET['tanggal_selesai'] ?? date("$nextYear-$nextMonth-25");
// } else {
//     // Jika hari ini < 26, maka rentang: 26 bulan lalu sampai 25 bulan ini
//     $prevMonth = date("m") == 1 ? 12 : date("m") - 1;
//     $prevYear = date("m") == 1 ? date("Y") - 1 : date("Y");
//     $tanggal_mulai = $_GET['tanggal_mulai'] ?? date("$prevYear-$prevMonth-26");
//     $tanggal_selesai = $_GET['tanggal_selesai'] ?? date("Y-m-25");
// }

$rows = [];
if (file_exists("database.csv")) {
    $file = fopen("database.csv", "r");
    while (($data = fgetcsv($file)) !== FALSE) {
        $rows[] = $data;
    }
    fclose($file);
}

// Filter berdasarkan range tanggal
$dataTersaring = array_filter($rows, function ($row) use ($tanggal_mulai, $tanggal_selesai) {
    if (!isset($row[0])) return false;
    $tanggal = date("Y-m-d", strtotime($row[0]));
    return $tanggal >= $tanggal_mulai && $tanggal <= $tanggal_selesai;
});

// Hitung statistik
$totalData = count($dataTersaring);
$karyawanUnik = [];
$totalHadir = 0;

foreach ($dataTersaring as $row) {
    $nama = $row[2] ?? '';
    if ($nama && !in_array($nama, $karyawanUnik)) {
        $karyawanUnik[] = $nama;
    }
    if (!empty($row[3])) {
        $totalHadir++;
    }
}

$jumlahKaryawan = count($karyawanUnik);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Presensi Per-Tanggal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --success-color: #4cc9f0;
            --danger-color: #f72585;
            --warning-color: #f8961e;
            --light-bg: #f8f9fa;
        }
        
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .app-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .app-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }
        
        .content-container {
            padding: 1rem;
        }
        
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: none;
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid #eaeaea;
            padding: 1rem 1.5rem;
            font-weight: 600;
            border-radius: 12px 12px 0 0 !important;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .stats-card {
            text-align: center;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        
        .stats-card i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .stats-primary {
            background-color: rgba(67, 97, 238, 0.15);
            color: var(--primary-color);
        }
        
        .stats-success {
            background-color: rgba(76, 201, 240, 0.15);
            color: var(--success-color);
        }
        
        .stats-warning {
            background-color: rgba(248, 150, 30, 0.15);
            color: var(--warning-color);
        }
        
        .btn-filter {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-export {
            background: linear-gradient(135deg, var(--success-color), #38b6ff);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-print {
            background: linear-gradient(135deg, var(--warning-color), #f9a64c);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.75rem;
            border: 1px solid #ddd;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.15);
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
        }
        
        .presensi-table {
            width: 100%;
            min-width: 600px;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .presensi-table th {
            background-color: #f7f8fc;
            padding: 0.75rem;
            font-weight: 600;
            text-align: center;
            border-bottom: 2px solid #eaeaea;
        }
        
        .presensi-table td {
            padding: 0.75rem;
            vertical-align: middle;
            border-bottom: 1px solid #eaeaea;
            background-color: white;
        }
        
        .presensi-table tr:last-child td {
            border-bottom: none;
        }
        
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }
        
        @media (max-width: 768px) {
            .app-title {
                font-size: 1.25rem;
            }
            
            .content-container {
                padding: 0.75rem;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            .stats-card {
                padding: 0.75rem;
            }
            
            .stats-card i {
                font-size: 1.5rem;
            }
            
            .btn-filter, .btn-export, .btn-print {
                padding: 0.6rem 1rem;
                font-size: 0.875rem;
            }
        }
        
        @media (max-width: 576px) {
            .app-header {
                padding: 0.75rem;
            }
            
            .presensi-table {
                font-size: 0.875rem;
            }
            
            .presensi-table th, 
            .presensi-table td {
                padding: 0.5rem;
            }
            
            .form-control, .form-select {
                padding: 0.6rem;
            }
        }
        
        @media print {
            .app-header, .card-header, .btn {
                display: none !important;
            }
            
            body {
                background-color: white;
                padding: 0;
                margin: 0;
            }
            
            .content-container {
                padding: 0;
            }
            
            .card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>
<body>
<div class="app-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="app-title">Laporan Presensi Per-Tanggal</h1>
        <a href="index.php" class="btn btn-light">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="content-container">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-filter me-2"></i> Filter Laporan
        </div>
        <div class="card-body">
            <form method="get">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="tanggal_mulai" class="form-label fw-bold">Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="<?= htmlspecialchars($tanggal_mulai) ?>">
                    </div>
                    <div class="col-md-5">
                        <label for="tanggal_selesai" class="form-label fw-bold">Sampai Tanggal</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" value="<?= htmlspecialchars($tanggal_selesai) ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-filter w-100">
                            <i class="fas fa-search me-1"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="stats-card stats-primary">
                <i class="fas fa-calendar-alt"></i>
                <h4><?= $totalData ?></h4>
                <p class="mb-0">Total Presensi</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card stats-success">
                <i class="fas fa-users"></i>
                <h4><?= $jumlahKaryawan ?></h4>
                <p class="mb-0">Jumlah Karyawan</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card stats-warning">
                <i class="fas fa-user-check"></i>
                <h4><?= $totalHadir ?></h4>
                <p class="mb-0">Kehadiran</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>
                <i class="fas fa-table me-2"></i> Data Presensi
                <span class="badge bg-primary ms-2"><?= $totalData ?> Data</span>
            </span>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-export" onclick="exportCSV()">
                    <i class="fas fa-download me-1"></i> Ekspor
                </button>
                <button type="button" class="btn btn-print" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> Cetak
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-container">
                <?php if ($totalData > 0): ?>
                    <table class="presensi-table">
                        <thead>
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
                            $no = 1;
                            foreach ($dataTersaring as $row) {
                                echo "<tr>";
                                echo "<td class='text-center'>{$no}</td>";
                                echo "<td>" . htmlspecialchars($row[0]) . "</td>";
                                echo "<td>" . htmlspecialchars(ubahHariKeIndonesia($row[1])) . "</td>";
                                echo "<td>" . htmlspecialchars($row[2]) . "</td>";
                                echo "<td class='text-center'>" . (!empty($row[3]) ? htmlspecialchars($row[3]) : '<span class="text-muted">-</span>') . "</td>";
                                echo "<td class='text-center'>" . (!empty($row[4]) ? htmlspecialchars($row[4]) : '<span class="text-muted">-</span>') . "</td>";
                                echo "</tr>";
                                $no++;
                            }
                            ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <h5>Tidak ada data pada rentang tanggal ini</h5>
                        <p>Ubah filter tanggal untuk melihat data presensi</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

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

    let csvContent = rows.map(e => e.join(",")).join("\n");
    const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
    const url = URL.createObjectURL(blob);

    const link = document.createElement("a");
    link.setAttribute("href", url);
    link.setAttribute("download", "laporan_presensi_<?= $tanggal_mulai ?>_sd_<?= $tanggal_selesai ?>.csv");
    link.style.display = "none";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Konfirmasi sebelum ekspor
document.addEventListener('DOMContentLoaded', function() {
    const exportBtn = document.querySelector('.btn-export');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            if (<?= $totalData ?> === 0) {
                alert('Tidak ada data untuk diekspor. Silakan ubah filter tanggal.');
                return false;
            }
            
            if (confirm('Ekspor data presensi ke file CSV?')) {
                exportCSV();
            }
        });
    }
});
</script>
</body>
</html>