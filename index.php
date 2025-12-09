<?php
date_default_timezone_set("Asia/Jakarta");

// Data karyawan
$karyawan = [
    "Muhammad Taufiqur Rosyid S.Pd",
    "Karyawan Lain 1",
    "Karyawan Lain 2"
];

$selected_nama = $_POST["nama"] ?? "Muhammad Taufiqur Rosyid S.Pd";
$tanggal = date("Y-m-d");
$bulan_tahun = date("Y-m");
$hari = date("l");
$action = $_POST["action"] ?? null;

// Baca CSV
$rows = [];
if (file_exists("database.csv")) {
    $file = fopen("database.csv", "r");
    while (($data = fgetcsv($file)) !== FALSE) {
        $rows[] = $data;
    }
    fclose($file);
}

// Cek status datang/pulang hari ini
$statusDatang = false;
$statusPulang = false;
$waktuDatang = "";
$waktuPulang = "";

foreach ($rows as $row) {
    if ($row[0] === $tanggal && $row[2] === $selected_nama) {
        $statusDatang = !empty($row[3]);
        $statusPulang = !empty($row[4]);
        $waktuDatang = $row[3] ?? "";
        $waktuPulang = $row[4] ?? "";
        break;
    }
}

// Simpan/update presensi
function simpanPresensi($nama, $action) {
    $tanggal = date("Y-m-d");
    $hari = date("l");

    $rows = [];
    if (file_exists("database.csv")) {
        $file = fopen("database.csv", "r");
        while (($data = fgetcsv($file)) !== FALSE) {
            // Pastikan setiap baris ada 5 kolom agar tidak terjadi kekurangan data
            $data = array_pad($data, 5, "");
            $rows[] = $data;
        }
        fclose($file);
    }

    $found = false;
    foreach ($rows as &$row) {
        // Pastikan row ada 5 kolom
        $row = array_pad($row, 5, "");
        if ($row[0] === $tanggal && $row[2] === $nama) {
            if ($action === "datang" && empty($row[3])) {
                // Isi kolom datang jika belum ada isinya
                $row[3] = date("H:i:s");
            } elseif ($action === "pulang" && empty($row[4])) {
                // Isi kolom pulang jika belum ada isinya
                $row[4] = date("H:i:s");
            }
            $found = true;
            break;
        }
    }
    unset($row); // Lepaskan referensi

    if (!$found) {
        $datang = $action === "datang" ? date("H:i:s") : "";
        $pulang = $action === "pulang" ? date("H:i:s") : "";
        $rows[] = [$tanggal, $hari, $nama, $datang, $pulang];
    }

    $file = fopen("database.csv", "w");
    foreach ($rows as $row) {
        fputcsv($file, $row);
    }
    fclose($file);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $action && $selected_nama) {
    simpanPresensi($selected_nama, $action);
    header("Location: index.php?success=1&nama=" . urlencode($selected_nama));
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Presensi Karyawan</title>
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
        
        .status-card {
            text-align: center;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        
        .status-card i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .status-datang {
            background-color: rgba(76, 201, 240, 0.15);
            color: #4cc9f0;
        }
        
        .status-pulang {
            background-color: rgba(247, 37, 133, 0.15);
            color: #f72585;
        }
        
        .btn-presensi {
            padding: 1.5rem;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 12px;
            border: none;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 120px;
        }
        
        .btn-presensi i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .btn-presensi:disabled {
            opacity: 0.7;
        }
        
        .btn-datang {
            background: linear-gradient(135deg, var(--success-color), #38b6ff);
            color: white;
        }
        
        .btn-datang:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(76, 201, 240, 0.3);
        }
        
        .btn-pulang {
            background: linear-gradient(135deg, var(--danger-color), #e91e63);
            color: white;
        }
        
        .btn-pulang:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(247, 37, 133, 0.3);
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
        
        .form-select {
            border-radius: 8px;
            padding: 0.75rem;
            border: 1px solid #ddd;
        }
        
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.15);
        }
        
        .admin-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            justify-content: flex-end;
        }
        
        .admin-button {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 500;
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
        
        .alert-notification {
            position: fixed;
            top: 90px;
            right: 20px;
            z-index: 1050;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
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
            
            .btn-presensi {
                padding: 1.25rem;
                font-size: 1.1rem;
                min-height: 100px;
            }
            
            .btn-presensi i {
                font-size: 1.75rem;
            }
            
            .admin-buttons {
                justify-content: center;
                margin-top: 1rem;
            }
            
            .admin-button {
                flex: 1;
                text-align: center;
                min-width: 120px;
            }
        }
        
        @media (max-width: 576px) {
            .app-header {
                padding: 0.75rem;
            }
            
            .btn-presensi {
                padding: 1rem;
                font-size: 1rem;
                min-height: 90px;
            }
            
            .btn-presensi i {
                font-size: 1.5rem;
            }
            
            .presensi-table {
                font-size: 0.875rem;
            }
            
            .presensi-table th, 
            .presensi-table td {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
<div class="app-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="app-title">Presensi Karyawan</h1>
        <div class="admin-buttons">
            <a href="edit.php" class="btn btn-warning admin-button">
                <i class="fas fa-user-cog me-1"></i>
            </a>
            <!--<a href="laporan.php" class="btn btn-light admin-button">-->
            <!--    <i class="fas fa-file-alt me-1"></i>-->
            <!--</a>-->
            <a href="laporan-tanggal.php" class="btn btn-light admin-button">
                <i class="fas fa-calendar-alt me-1"></i>
            </a>
        </div>
    </div>
</div>

<div class="content-container">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> Presensi berhasil disimpan.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            Presensi Hari Ini - <?= date('d F Y') ?>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="mb-4">
                    <label class="form-label fw-bold">Nama Karyawan</label>
                    <select name="nama" class="form-select" onchange="this.form.submit()">
                        <?php foreach ($karyawan as $nama): ?>
                            <option value="<?= htmlspecialchars($nama) ?>" <?= $nama === $selected_nama ? "selected" : "" ?>>
                                <?= htmlspecialchars($nama) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="row  mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <button type="submit" name="action" value="datang"
                                class="btn btn-datang btn-presensi w-100"
                                <?= $statusDatang ? 'disabled' : '' ?>>
                            <i class="fas fa-fingerprint"></i>
                            Presensi Datang
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" name="action" value="pulang"
                                class="btn btn-pulang btn-presensi w-100"
                                <?= $statusPulang ? 'disabled' : '' ?>>
                            <i class="fas fa-door-open"></i>
                            Presensi Pulang
                        </button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="status-card status-datang">
                            <i class="fas fa-sign-in-alt"></i>
                            <h5>Status Datang</h5>
                            <p class="mb-0 fw-bold"><?= $statusDatang ? $waktuDatang : 'Belum Presensi' ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="status-card status-pulang">
                            <i class="fas fa-sign-out-alt"></i>
                            <h5>Status Pulang</h5>
                            <p class="mb-0 fw-bold"><?= $statusPulang ? $waktuPulang : 'Belum Presensi' ?></p>
                        </div>
                    </div>
                </div>

                
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Rekap Presensi Bulan Ini (<?= date("F Y", strtotime($tanggal)) ?>)</span>
            <a href="laporan.php" class="btn btn-sm btn-outline-primary">
                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-container">
                <?php
                $adaData = false;
                $dataBulanIni = [];
                
                foreach ($rows as $row) {
                    if (!empty($row[0]) && date("Y-m", strtotime($row[0])) === $bulan_tahun && $row[2] === $selected_nama) {
                        $dataBulanIni[] = $row;
                        $adaData = true;
                    }
                }
                ?>
                
                <?php if ($adaData): ?>
                    <table class="presensi-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th>Datang</th>
                                <th>Pulang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($dataBulanIni as $row) {
                                echo "<tr>";
                                echo "<td class='text-center'>{$no}</td>";
                                echo "<td>" . htmlspecialchars($row[0]) . "</td>";
                                
                                // Konversi hari Inggris ke Indonesia
                                $hariMap = [
                                    "Monday"    => "Senin",
                                    "Tuesday"   => "Selasa",
                                    "Wednesday" => "Rabu",
                                    "Thursday"  => "Kamis",
                                    "Friday"    => "Jumat",
                                    "Saturday"  => "Sabtu",
                                    "Sunday"    => "Minggu",
                                ];
                                $hariInggris = $row[1] ?? "Monday";
                                $hariIndonesia = $hariMap[$hariInggris] ?? $hariInggris;
                                
                                echo "<td>{$hariIndonesia}</td>";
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
                        <h5>Belum ada data presensi bulan ini</h5>
                        <p>Lakukan presensi untuk melihat data di sini</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-hide alert setelah 5 detik
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        }
        
        // Konfirmasi sebelum presensi
        const buttons = document.querySelectorAll('.btn-presensi');
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.disabled) {
                    e.preventDefault();
                    return;
                }
                
                const action = this.value === 'datang' ? 'datang' : 'pulang';
                const message = `Apakah Anda yakin ingin melakukan presensi ${action}?`;
                
                if (!confirm(message)) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
</body>
</html>