<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$filename = "database.csv";
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['data'])) {
    $data = $_POST['data'];
    $file = fopen($filename, 'w');
    foreach ($data as $row) {
        fputcsv($file, $row);
    }
    fclose($file);
    $success = true;
}

$rows = [];
if (file_exists($filename)) {
    $file = fopen($filename, 'r');
    while (($data = fgetcsv($file)) !== FALSE) {
        $rows[] = $data;
    }
    fclose($file);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Presensi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --success-color: #4cc9f0;
            --danger-color: #f72585;
            --light-bg: #f8f9fa;
        }
        
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .app-container {
            max-width: 100%;
            padding: 0;
        }
        
        .app-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .app-title {
            font-size: 1.25rem;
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
        
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
        }
        
        .presensi-table {
            width: 100%;
            min-width: 700px;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .presensi-table th {
            background-color: #f7f8fc;
            padding: 0.75rem;
            font-weight: 600;
            text-align: center;
            border-bottom: 2px solid #eaeaea;
            position: sticky;
            top: 0;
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
        
        .presensi-table tr:hover td {
            background-color: #f8f9fa;
        }
        
        .form-control-sm {
            border-radius: 6px;
            border: 1px solid #ddd;
            padding: 0.5rem;
            font-size: 0.875rem;
        }
        
        .form-control-sm:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.15);
        }
        
        .form-select-sm {
            border-radius: 6px;
            border: 1px solid #ddd;
            padding: 0.5rem;
            font-size: 0.875rem;
        }
        
        .btn-action {
            padding: 0.4rem 0.6rem;
            border-radius: 6px;
            font-size: 0.75rem;
            margin: 0.1rem;
        }
        
        .btn-add {
            background-color: var(--success-color);
            border-color: var(--success-color);
            color: white;
        }
        
        .btn-remove {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
            color: white;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .floating-buttons {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            z-index: 100;
        }
        
        .floating-button {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            font-size: 1.25rem;
        }
        
        .alert-notification {
            position: fixed;
            top: 80px;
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
                font-size: 1.1rem;
            }
            
            .content-container {
                padding: 0.75rem;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            .presensi-table th,
            .presensi-table td {
                padding: 0.5rem;
            }
            
            .floating-buttons {
                bottom: 1rem;
                right: 1rem;
            }
            
            .action-buttons {
                flex-direction: row;
                justify-content: center;
            }
        }
        
        @media (max-width: 576px) {
            .app-header {
                padding: 0.75rem;
            }
            
            .app-title {
                font-size: 1rem;
            }
            
            .card-header {
                padding: 0.75rem 1rem;
            }
            
            .presensi-table {
                font-size: 0.875rem;
            }
            
            .form-control-sm, .form-select-sm {
                font-size: 0.8125rem;
                padding: 0.375rem;
            }
        }
    </style>
</head>
<body>
<div class="app-container">
    <div class="app-header">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="app-title">Edit Data Presensi</h1>
            <a href="edit.php?logout=1" class="btn btn-sm btn-light">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>

    <div class="content-container">
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> Data berhasil disimpan.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Daftar Presensi</span>
                <span class="badge bg-primary"><?php echo count($rows); ?> Data</span>
            </div>
            <div class="card-body p-0">
                <form method="post" id="formPresensi">
                    <div class="table-container">
                        <?php if (count($rows) > 0): ?>
                            <table class="presensi-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Hari</th>
                                        <th>Nama</th>
                                        <th>Datang</th>
                                        <th>Pulang</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows as $i => $row): ?>
                                        <tr>
                                            <td>
                                                <input type="text" name="data[<?= $i ?>][0]" 
                                                       value="<?= htmlspecialchars($row[0] ?? '') ?>" 
                                                       class="form-control form-control-sm">
                                            </td>
                                            <td>
                                                <select name="data[<?= $i ?>][1]" class="form-select form-select-sm">
                                                    <?php
                                                    $hariMap = [
                                                        "Monday"    => "Senin",
                                                        "Tuesday"   => "Selasa",
                                                        "Wednesday" => "Rabu",
                                                        "Thursday"  => "Kamis",
                                                        "Friday"    => "Jumat",
                                                        "Saturday"  => "Sabtu",
                                                        "Sunday"    => "Minggu",
                                                    ];
                                            
                                                    $selectedHari = $row[1] ?? "";
                                                    foreach ($hariMap as $en => $id): ?>
                                                        <option value="<?= $en ?>" <?= ($en == $selectedHari) ? 'selected' : '' ?>>
                                                            <?= $id ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="data[<?= $i ?>][2]" 
                                                       value="<?= htmlspecialchars($row[2] ?? '') ?>" 
                                                       class="form-control form-control-sm">
                                            </td>
                                            <td>
                                                <input type="text" name="data[<?= $i ?>][3]" 
                                                       value="<?= htmlspecialchars($row[3] ?? '') ?>" 
                                                       class="form-control form-control-sm">
                                            </td>
                                            <td>
                                                <input type="text" name="data[<?= $i ?>][4]" 
                                                       value="<?= htmlspecialchars($row[4] ?? '') ?>" 
                                                       class="form-control form-control-sm">
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button type="button" class="btn btn-sm btn-add btn-action" onclick="tambahBaris(this)">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-remove btn-action" onclick="hapusBaris(this)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-clipboard-list"></i>
                                <h5>Belum ada data presensi</h5>
                                <p>Klik tombol tambah untuk menambahkan data baru</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (count($rows) > 0): ?>
                        <div class="card-footer bg-white d-flex justify-content-between py-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <?php if (count($rows) === 0): ?>
            <div class="d-grid gap-2">
                <button type="button" class="btn btn-primary btn-lg" onclick="tambahBarisPertama()">
                    <i class="fas fa-plus me-2"></i> Tambah Data Baru
                </button>
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="floating-buttons d-md-none">
    <button type="button" class="floating-button btn btn-primary" onclick="scrollToTop()">
        <i class="fas fa-arrow-up"></i>
    </button>
    <?php if (count($rows) > 0): ?>
        <button type="button" class="floating-button btn btn-success" onclick="tambahBarisTerakhir()">
            <i class="fas fa-plus"></i>
        </button>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function reindexTable() {
    let rows = document.querySelectorAll(".presensi-table tbody tr");
    rows.forEach((tr, i) => {
        let inputs = tr.querySelectorAll("input, select");
        inputs.forEach((el, j) => {
            el.name = "data[" + i + "][" + j + "]";
        });
    });
}

function hapusBaris(button) {
    if (confirm("Yakin ingin menghapus baris ini?")) {
        button.closest("tr").remove();
        reindexTable();
        
        // Jika tidak ada baris lagi, reload halaman untuk menampilkan empty state
        if (document.querySelectorAll(".presensi-table tbody tr").length === 0) {
            location.reload();
        }
    }
}

function tambahBaris(button) {
    let tr = button.closest("tr");
    let newRow = tr.cloneNode(true);
    
    // Kosongkan input
    newRow.querySelectorAll("input").forEach(input => input.value = "");
    
    // Reset select ke nilai default
    newRow.querySelectorAll("select").forEach(select => select.selectedIndex = 0);
    
    tr.parentNode.insertBefore(newRow, tr.nextSibling);
    reindexTable();
    
    // Beri sedikit animasi scroll ke baris baru
    newRow.scrollIntoView({behavior: 'smooth', block: 'center'});
    
    // Highlight baris baru
    newRow.style.backgroundColor = '#e8f5e9';
    setTimeout(() => {
        newRow.style.backgroundColor = '';
    }, 1000);
}

function tambahBarisPertama() {
    // Buat tabel jika belum ada
    if (document.querySelector(".presensi-table tbody") === null) {
        const emptyState = document.querySelector(".empty-state");
        const tableContainer = document.querySelector(".table-container");
        
        emptyState.remove();
        
        const table = document.createElement("table");
        table.className = "presensi-table";
        table.innerHTML = `
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Nama</th>
                    <th>Datang</th>
                    <th>Pulang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        `;
        
        tableContainer.appendChild(table);
        
        // Tambahkan card footer dengan tombol simpan
        const cardBody = document.querySelector(".card-body");
        const cardFooter = document.createElement("div");
        cardFooter.className = "card-footer bg-white d-flex justify-content-between py-3";
        cardFooter.innerHTML = `
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
            </button>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        `;
        cardBody.appendChild(cardFooter);
        
        // Sembunyikan tombol tambah data pertama
        document.querySelector(".d-grid").style.display = 'none';
        
        // Tampilkan floating button tambah
        document.querySelector(".floating-buttons").innerHTML += `
            <button type="button" class="floating-button btn btn-success" onclick="tambahBarisTerakhir()">
                <i class="fas fa-plus"></i>
            </button>
        `;
    }
    
    // Tambahkan baris pertama
    const tbody = document.querySelector(".presensi-table tbody");
    const newRow = document.createElement("tr");
    newRow.innerHTML = `
        <td>
            <input type="text" name="data[0][0]" class="form-control form-control-sm">
        </td>
        <td>
            <select name="data[0][1]" class="form-select form-select-sm">
                <option value="Monday">Senin</option>
                <option value="Tuesday">Selasa</option>
                <option value="Wednesday">Rabu</option>
                <option value="Thursday">Kamis</option>
                <option value="Friday">Jumat</option>
                <option value="Saturday">Sabtu</option>
                <option value="Sunday">Minggu</option>
            </select>
        </td>
        <td>
            <input type="text" name="data[0][2]" class="form-control form-control-sm">
        </td>
        <td>
            <input type="text" name="data[0][3]" class="form-control form-control-sm">
        </td>
        <td>
            <input type="text" name="data[0][4]" class="form-control form-control-sm">
        </td>
        <td>
            <div class="action-buttons">
                <button type="button" class="btn btn-sm btn-add btn-action" onclick="tambahBaris(this)">
                    <i class="fas fa-plus"></i>
                </button>
                <button type="button" class="btn btn-sm btn-remove btn-action" onclick="hapusBaris(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </td>
    `;
    
    tbody.appendChild(newRow);
}

function tambahBarisTerakhir() {
    const rows = document.querySelectorAll(".presensi-table tbody tr");
    if (rows.length > 0) {
        tambahBaris(rows[rows.length - 1].querySelector(".btn-add"));
    } else {
        tambahBarisPertama();
    }
}

function scrollToTop() {
    window.scrollTo({top: 0, behavior: 'smooth'});
}

// Auto-hide alert setelah 5 detik
document.addEventListener('DOMContentLoaded', function() {
    const alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    }
});
</script>
</body>
</html>