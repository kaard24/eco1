<?php
// ADMIN/riwayat.php
session_start();

// Include koneksi
include 'koneksi.php';

// Cek login admin
if(!isset($_GET['user']) || !isset($_GET['level'])) {
    header("location: ../index.php?pesan=belum_login");
    exit();
}

$username = $_GET['user'];
$level = $_GET['level'];

// Cek apakah user adalah admin
if($level !== 'admin') {
    header("location: ../index.php?pesan=bukan_admin");
    exit();
}

// Ambil data admin
$admin_query = mysqli_query($koneksi, "SELECT * FROM login08 WHERE username='$username' AND level='admin'");
$admin_data = mysqli_fetch_assoc($admin_query);

if(!$admin_data) {
    header("location: ../index.php?pesan=admin_tidak_ditemukan");
    exit();
}

// Filter parameter
$filter_tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$filter_user = isset($_GET['filter_user']) ? $_Get['filter_user'] : '';
$filter_metode = isset($_GET['metode']) ? $_GET['metode'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build query conditions
$conditions = array();
if(!empty($filter_tanggal)) {
    $conditions[] = "DATE(t.tanggal_transaksi) = '$filter_tanggal'";
}
if(!empty($filter_user)) {
    $conditions[] = "u.username LIKE '%$filter_user%'";
}
if(!empty($filter_metode)) {
    $conditions[] = "t.metode_pembayaran = '$filter_metode'";
}
if(!empty($search)) {
    $conditions[] = "(t.id_transaksi LIKE '%$search%' OR t.nama_penerima LIKE '%$search%' OR u.username LIKE '%$search%' OR t.no_hp LIKE '%$search%')";
}

$where_clause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

// Query untuk riwayat transaksi dengan limit dan offset
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$transaksi_query = mysqli_query($koneksi, "
    SELECT t.*, 
           u.username as nama_user,
           u.email as email_user,
           COUNT(d.id_detail) as jumlah_item,
           SUM(d.jumlah) as total_barang
    FROM transaksi08 t 
    INNER JOIN login08 u ON t.id_login = u.id_login 
    LEFT JOIN detail_transaksi08 d ON t.id_transaksi = d.id_transaksi 
    $where_clause
    GROUP BY t.id_transaksi 
    ORDER BY t.tanggal_transaksi DESC
    LIMIT $limit OFFSET $offset
");

// Query untuk total records (untuk pagination)
$total_query = mysqli_query($koneksi, "
    SELECT COUNT(DISTINCT t.id_transaksi) as total
    FROM transaksi08 t 
    INNER JOIN login08 u ON t.id_login = u.id_login 
    $where_clause
");
$total_result = mysqli_fetch_assoc($total_query);
$total_records = $total_result['total'];
$total_pages = ceil($total_records / $limit);

// Query untuk statistik - DIUBAH: Hapus referensi ke kolom status
$stats_query = mysqli_query($koneksi, "
    SELECT 
        COUNT(*) as total_transaksi,
        SUM(total_harga) as total_pendapatan,
        AVG(total_harga) as rata_transaksi,
        COUNT(DISTINCT id_login) as total_pelanggan
    FROM transaksi08
    " . (!empty($conditions) ? "WHERE " . str_replace('t.', '', implode(" AND ", $conditions)) : "")
);
$stats = mysqli_fetch_assoc($stats_query);

// Tambahkan default value untuk field yang dihapus
if(!isset($stats['transaksi_selesai'])) $stats['transaksi_selesai'] = $stats['total_transaksi'] ?? 0;
if(!isset($stats['transaksi_pending'])) $stats['transaksi_pending'] = 0;

// Query untuk chart data (30 hari terakhir)
$chart_query = mysqli_query($koneksi, "
    SELECT 
        DATE(tanggal_transaksi) as tanggal,
        COUNT(*) as jumlah_transaksi,
        SUM(total_harga) as total_harian
    FROM transaksi08 
    WHERE tanggal_transaksi >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY DATE(tanggal_transaksi)
    ORDER BY tanggal ASC
");

// Ambil data untuk chart
$chart_labels = array();
$chart_data = array();
$chart_revenue = array();
while($chart_row = mysqli_fetch_assoc($chart_query)) {
    $chart_labels[] = date('d M', strtotime($chart_row['tanggal']));
    $chart_data[] = $chart_row['jumlah_transaksi'];
    $chart_revenue[] = $chart_row['total_harian'];
}

// Query untuk metode pembayaran statistik
$method_query = mysqli_query($koneksi, "
    SELECT 
        metode_pembayaran,
        COUNT(*) as jumlah,
        SUM(total_harga) as total
    FROM transaksi08 
    GROUP BY metode_pembayaran
    ORDER BY jumlah DESC
    LIMIT 5
");

// Query untuk top pelanggan
$top_customers_query = mysqli_query($koneksi, "
    SELECT 
        u.username,
        u.email,
        COUNT(t.id_transaksi) as jumlah_transaksi,
        SUM(t.total_harga) as total_belanja
    FROM transaksi08 t
    INNER JOIN login08 u ON t.id_login = u.id_login
    GROUP BY u.id_login
    ORDER BY total_belanja DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - FASHION HUB Admin</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* ===== VARIABLES & RESET ===== */
        :root {
            --primary: #1E3A5F;
            --primary-light: #2b4a7a;
            --primary-dark: #0f2640;
            --secondary: #F8F5F0;
            --accent: #B8860B;
            --accent-light: #d4a83c;
            --text: #333333;
            --text-light: #666666;
            --text-lighter: #999999;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --info: #3B82F6;
            --border: #E5E7EB;
            --sidebar-bg: #0f2640;
            --sidebar-hover: #1a3a5f;
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            --shadow-light: 0 4px 12px rgba(0, 0, 0, 0.05);
            --radius: 12px;
            --radius-sm: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--secondary);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, var(--primary) 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .logo-icon {
            font-size: 36px;
            color: var(--accent);
        }

        .brand-text h1 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: white;
        }

        .brand-text p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 300;
        }

        .user-profile {
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.05);
            margin: 20px;
            border-radius: var(--radius-sm);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .profile-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 20px;
            color: white;
            box-shadow: 0 4px 10px rgba(184, 134, 11, 0.3);
        }

        .profile-info {
            flex: 1;
        }

        .profile-name {
            font-weight: 600;
            font-size: 16px;
            color: white;
            margin-bottom: 4px;
        }

        .profile-role {
            font-size: 13px;
            color: var(--accent);
            background: rgba(184, 134, 11, 0.1);
            padding: 4px 10px;
            border-radius: 12px;
            display: inline-block;
            font-weight: 500;
        }

        .nav-menu {
            list-style: none;
            padding: 0 20px;
            margin-top: 20px;
        }

        .nav-item {
            margin-bottom: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            border-radius: var(--radius-sm);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .nav-link:hover {
            background: var(--sidebar-hover);
            color: white;
            border-left: 4px solid var(--accent);
        }

        .nav-link.active {
            background: linear-gradient(90deg, rgba(184, 134, 11, 0.2) 0%, rgba(184, 134, 11, 0.1) 100%);
            color: white;
            border-left: 4px solid var(--accent);
            font-weight: 600;
        }

        .nav-link i {
            font-size: 18px;
            width: 24px;
            text-align: center;
            color: var(--accent);
        }

        .nav-link.active i {
            color: white;
        }

        .logout-section {
            padding: 30px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        .logout-btn {
            width: 100%;
            padding: 14px;
            background: rgba(239, 68, 68, 0.2);
            color: white;
            border: 2px solid rgba(239, 68, 68, 0.3);
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.3);
            border-color: rgba(239, 68, 68, 0.5);
            transform: translateY(-2px);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }

        /* ===== TOP BAR ===== */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px 0;
            border-bottom: 1px solid var(--border);
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-title i {
            color: var(--accent);
            font-size: 28px;
            background: rgba(184, 134, 11, 0.1);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .title-text h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
        }

        .title-text p {
            color: var(--text-light);
            font-size: 15px;
            margin-top: 5px;
        }

        .quick-actions {
            display: flex;
            gap: 15px;
        }

        .action-btn {
            padding: 12px 24px;
            background: white;
            color: var(--primary);
            border: 2px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .action-btn:hover {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(184, 134, 11, 0.2);
        }

        /* ===== STATS GRID ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
            border-top: 4px solid var(--accent);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .stat-1 { background: linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%); color: #065F46; }
        .stat-2 { background: linear-gradient(135deg, #DBEAFE 0%, #93C5FD 100%); color: #1E40AF; }
        .stat-3 { background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%); color: #92400E; }
        .stat-4 { background: linear-gradient(135deg, #FCE7F3 0%, #FBCFE8 100%); color: #9D174D; }

        .stat-content {
            flex: 1;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 15px;
            color: var(--text-light);
            font-weight: 500;
        }

        .stat-subtext {
            font-size: 13px;
            color: var(--text-lighter);
            margin-top: 4px;
        }

        /* ===== FILTER SECTION ===== */
        .filter-section {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            padding: 25px;
            margin-bottom: 30px;
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .filter-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-title i {
            color: var(--accent);
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary);
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(184, 134, 11, 0.1);
            outline: none;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%231E3A5F' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            align-items: flex-end;
        }

        .btn {
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            height: 48px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 58, 95, 0.2);
        }

        .btn-secondary {
            background: var(--secondary);
            color: var(--primary);
            border: 2px solid var(--border);
            height: 48px;
        }

        .btn-secondary:hover {
            background: var(--border);
            border-color: var(--text-lighter);
            transform: translateY(-2px);
        }

        /* ===== CHARTS SECTION ===== */
        .charts-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        .chart-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            overflow: hidden;
        }

        .chart-header {
            padding: 20px 25px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chart-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-title i {
            color: var(--accent);
        }

        .chart-period {
            font-size: 13px;
            color: var(--text-lighter);
            background: var(--secondary);
            padding: 4px 12px;
            border-radius: 20px;
        }

        .chart-body {
            padding: 20px;
            height: 300px;
            position: relative;
        }

        /* ===== TRANSACTIONS TABLE ===== */
        .table-section {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow-light);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .table-header {
            padding: 25px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .table-title i {
            color: var(--accent);
        }

        .table-info {
            font-size: 14px;
            color: var(--text-light);
        }

        .transactions-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .transactions-table thead {
            background: var(--secondary);
        }

        .transactions-table th {
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
            color: var(--primary);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border);
            white-space: nowrap;
        }

        .transactions-table tbody tr {
            border-bottom: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .transactions-table tbody tr:hover {
            background: rgba(184, 134, 11, 0.05);
        }

        .transactions-table td {
            padding: 18px 20px;
            vertical-align: middle;
        }

        /* Badge Styles */
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            min-width: 80px;
        }

        .badge-id {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info);
            border: 1px solid rgba(59, 130, 246, 0.2);
            font-family: monospace;
            padding: 6px 12px;
        }

        .badge-method {
            background: rgba(184, 134, 11, 0.1);
            color: var(--accent);
            border: 1px solid rgba(184, 134, 11, 0.2);
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            min-width: 80px;
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        /* Customer Info */
        .customer-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .customer-name {
            font-weight: 600;
            color: var(--primary);
        }

        .customer-username {
            font-size: 13px;
            color: var(--text-lighter);
        }

        .customer-contact {
            font-size: 12px;
            color: var(--text-light);
        }

        /* Transaction Details */
        .transaction-details {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .transaction-items {
            font-weight: 500;
            color: var(--primary);
        }

        .transaction-quantity {
            font-size: 12px;
            color: var(--text-light);
        }

        /* Price Display */
        .price-display {
            font-weight: 700;
            color: var(--accent);
            font-size: 16px;
        }

        /* Date Display */
        .date-display {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .date-day {
            font-weight: 600;
            color: var(--primary);
        }

        .date-time {
            font-size: 13px;
            color: var(--text-light);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 14px;
        }

        .action-btn.view {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info);
        }

        .action-btn.view:hover {
            background: var(--info);
            color: white;
            transform: translateY(-2px);
        }

        .action-btn.print {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .action-btn.print:hover {
            background: var(--success);
            color: white;
            transform: translateY(-2px);
        }

        .action-btn.delete {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .action-btn.delete:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-2px);
        }

        /* ===== PAGINATION ===== */
        .pagination-section {
            padding: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--secondary);
        }

        .pagination-info {
            font-size: 14px;
            color: var(--text-light);
        }

        .pagination {
            display: flex;
            gap: 8px;
        }

        .page-btn {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid var(--border);
            color: var(--primary);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .page-btn:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .page-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .page-btn.disabled {
            background: var(--secondary);
            color: var(--text-lighter);
            cursor: not-allowed;
            border-color: var(--border);
        }

        .page-btn.disabled:hover {
            background: var(--secondary);
            color: var(--text-lighter);
            border-color: var(--border);
            transform: none;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            color: var(--border);
        }

        .empty-state h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: var(--primary);
            font-weight: 600;
        }

        .empty-state p {
            font-size: 14px;
            margin-bottom: 20px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ===== FOOTER ===== */
        .admin-footer {
            text-align: center;
            padding: 25px 0;
            color: var(--text-light);
            font-size: 14px;
            border-top: 1px solid var(--border);
            margin-top: 40px;
        }

        .footer-logo {
            font-weight: 700;
            color: var(--primary);
            font-size: 18px;
            margin-bottom: 10px;
        }

        .footer-logo span {
            color: var(--accent);
        }

        /* ===== MOBILE MENU BUTTON ===== */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1002;
            background: var(--primary);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .mobile-menu-btn:hover {
            background: var(--primary-light);
            transform: scale(1.1);
        }

        /* ===== OVERLAY FOR MOBILE ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1001;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .mobile-menu-btn {
                display: block;
            }
        }

        @media (max-width: 992px) {
            .main-content {
                padding: 20px;
            }
            
            .top-bar {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
            
            .quick-actions {
                width: 100%;
                justify-content: flex-start;
                flex-wrap: wrap;
            }
            
            .filter-form {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            }
            
            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .charts-section {
                grid-template-columns: 1fr;
            }
            
            .transactions-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-btn {
                width: 100%;
            }
            
            .pagination-section {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 24px;
            }
            
            .stat-value {
                font-size: 28px;
            }
            
            .filter-form {
                grid-template-columns: 1fr;
            }
            
            .table-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .transactions-table th,
            .transactions-table td {
                padding: 12px 15px;
                font-size: 13px;
            }
            
            .badge {
                font-size: 11px;
                padding: 4px 8px;
                min-width: 70px;
            }
        }
    </style>
</head>
<body>
    <!-- MOBILE MENU BUTTON -->
    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
    </button>

    <!-- SIDEBAR OVERLAY -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="brand-logo">
                <div class="logo-icon">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="brand-text">
                    <h1>FASHION HUB</h1>
                    <p>Admin Dashboard</p>
                </div>
            </div>
        </div>
        
        <div class="user-profile">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($admin_data['username'], 0, 1)); ?>
            </div>
            <div class="profile-info">
                <div class="profile-name"><?php echo htmlspecialchars($admin_data['username']); ?></div>
                <div class="profile-role">
                    <i class="fas fa-user-shield"></i>
                    <?php echo ucfirst($admin_data['level']); ?>
                </div>
            </div>
        </div>
        
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="index.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="barang_add.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
                    <i class="fas fa-box"></i>
                    <span>Data Barang</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="user/data_user.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Data Pengguna</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="riwayat.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="nav-link active">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Transaksi</span>
                </a>
            </li>
        </ul>
        
        <div class="logout-section">
            <a href="../../index.php">
                <button class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- TOP BAR -->
        <div class="top-bar">
            <div class="page-title">
                <i class="fas fa-history"></i>
                <div class="title-text">
                    <h2>Riwayat Transaksi</h2>
                    <p>Kelola dan monitor semua transaksi pelanggan Fashion Hub</p>
                </div>
            </div>
            
           
        </div>

        <!-- STATISTICS GRID -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-1">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $stats['total_transaksi'] ?? 0; ?></div>
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-subtext"><?php echo date('M Y'); ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-2">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value">Rp <?php echo number_format($stats['total_pendapatan'] ?? 0, 0, ',', '.'); ?></div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-subtext">Rata-rata: Rp <?php echo number_format($stats['rata_transaksi'] ?? 0, 0, ',', '.'); ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-3">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $stats['total_pelanggan'] ?? 0; ?></div>
                    <div class="stat-label">Total Pelanggan</div>
                    <div class="stat-subtext"><?php echo $stats['total_transaksi'] ?? 0; ?> transaksi</div>
                </div>
            </div>
        </div>

        

        <!-- TRANSACTIONS TABLE -->
        <div class="table-section">
            <div class="table-header">
                <h3 class="table-title">
                    <i class="fas fa-list"></i>
                    Daftar Transaksi
                </h3>
                <div class="table-info">
                    Halaman <?php echo $page; ?> dari <?php echo $total_pages; ?> 
                    | Menampilkan <?php echo min($limit, mysqli_num_rows($transaksi_query)); ?> dari <?php echo $total_records; ?> transaksi
                </div>
            </div>
            
            <?php if(mysqli_num_rows($transaksi_query) == 0): ?>
                <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <h3>Belum Ada Transaksi</h3>
                    <p>Tidak ada transaksi yang ditemukan dengan filter yang dipilih.</p>
                    <a href="riwayat.php?user=<?php echo $username; ?>&level=<?php echo $level; ?>" class="btn btn-primary" style="margin-top: 20px;">
                        <i class="fas fa-redo"></i>
                        Reset Filter
                    </a>
                </div>
            <?php else: ?>
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Items</th>
                            <th>Metode</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($transaksi = mysqli_fetch_assoc($transaksi_query)): 
                            $tanggal = date('d M Y', strtotime($transaksi['tanggal_transaksi']));
                            $waktu = date('H:i', strtotime($transaksi['tanggal_transaksi']));
                        ?>
                            <tr>
                                <td>
                                    <span class="badge badge-id">#<?php echo str_pad($transaksi['id_transaksi'], 6, '0', STR_PAD_LEFT); ?></span>
                                </td>
                                <td>
                                    <div class="date-display">
                                        <span class="date-day"><?php echo $tanggal; ?></span>
                                        <span class="date-time"><?php echo $waktu; ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="customer-info">
                                        <span class="customer-name"><?php echo htmlspecialchars($transaksi['nama_penerima'] ?? 'N/A'); ?></span>
                                        <span class="customer-username">@<?php echo htmlspecialchars($transaksi['nama_user']); ?></span>
                                        <span class="customer-contact"><?php echo htmlspecialchars($transaksi['no_hp'] ?? 'N/A'); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="transaction-details">
                                        <span class="transaction-items"><?php echo $transaksi['jumlah_item']; ?> jenis</span>
                                        <span class="transaction-quantity"><?php echo $transaksi['total_barang']; ?> barang</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-method"><?php echo htmlspecialchars($transaksi['metode_pembayaran']); ?></span>
                                </td>
                                <td>
                                    <div class="price-display">
                                        Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="../TRANSAKSI/hasil_transaksi.php?id_transaksi=<?php echo $transaksi['id_transaksi']; ?>&user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                                           class="action-btn view"
                                           target="_blank"
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="../TRANSAKSI/cetak.php?id_transaksi=<?php echo $transaksi['id_transaksi']; ?>&user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                                           class="action-btn print"
                                           target="_blank"
                                           title="Cetak Struk">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <a href="transaksi_del.php?id=<?php echo $transaksi['id_transaksi']; ?>&user=<?php echo $username; ?>&level=<?php echo $level; ?>" 
                                           class="action-btn delete"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')"
                                           title="Hapus Transaksi">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <!-- PAGINATION -->
                <?php if($total_pages > 1): ?>
                <div class="pagination-section">
                    <div class="pagination-info">
                        Menampilkan <?php echo min($limit, mysqli_num_rows($transaksi_query)); ?> dari <?php echo $total_records; ?> transaksi
                    </div>
                    
                    <div class="pagination">
                        <a href="?user=<?php echo $username; ?>&level=<?php echo $level; ?>&page=<?php echo max(1, $page - 1); ?><?php echo !empty($filter_tanggal) ? '&tanggal=' . $filter_tanggal : ''; ?><?php echo !empty($filter_user) ? '&filter_user=' . $filter_user : ''; ?><?php echo !empty($filter_metode) ? '&metode=' . $filter_metode : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                           class="page-btn <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        
                        <?php for($i = 1; $i <= min(5, $total_pages); $i++): ?>
                            <a href="?user=<?php echo $username; ?>&level=<?php echo $level; ?>&page=<?php echo $i; ?><?php echo !empty($filter_tanggal) ? '&tanggal=' . $filter_tanggal : ''; ?><?php echo !empty($filter_user) ? '&filter_user=' . $filter_user : ''; ?><?php echo !empty($filter_metode) ? '&metode=' . $filter_metode : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                               class="page-btn <?php echo $page == $i ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if($total_pages > 5): ?>
                            <span class="page-btn disabled">...</span>
                            <a href="?user=<?php echo $username; ?>&level=<?php echo $level; ?>&page=<?php echo $total_pages; ?><?php echo !empty($filter_tanggal) ? '&tanggal=' . $filter_tanggal : ''; ?><?php echo !empty($filter_user) ? '&filter_user=' . $filter_user : ''; ?><?php echo !empty($filter_metode) ? '&metode=' . $filter_metode : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                               class="page-btn">
                                <?php echo $total_pages; ?>
                            </a>
                        <?php endif; ?>
                        
                        <a href="?user=<?php echo $username; ?>&level=<?php echo $level; ?>&page=<?php echo min($total_pages, $page + 1); ?><?php echo !empty($filter_tanggal) ? '&tanggal=' . $filter_tanggal : ''; ?><?php echo !empty($filter_user) ? '&filter_user=' . $filter_user : ''; ?><?php echo !empty($filter_metode) ? '&metode=' . $filter_metode : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                           class="page-btn <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- FOOTER -->
        <footer class="admin-footer">
            <div class="footer-logo">FASHION<span>HUB</span></div>
            <p>&copy; <?php echo date('Y'); ?> Fashion Hub Transaction Management System</p>
        </footer>
    </div>

    <script>
        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });
        
        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 1200 && 
                !sidebar.contains(e.target) && 
                e.target !== mobileMenuBtn) {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            }
        });
        
        // Auto-hide mobile menu button on large screens
        function checkScreenSize() {
            if (window.innerWidth > 1200) {
                sidebar.classList.add('active');
                mobileMenuBtn.style.display = 'none';
                sidebarOverlay.style.display = 'none';
            } else {
                sidebar.classList.remove('active');
                mobileMenuBtn.style.display = 'block';
            }
        }
        
        // Initial check and event listener
        checkScreenSize();
        window.addEventListener('resize', checkScreenSize);

        // Confirm before delete
        document.querySelectorAll('.action-btn.delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if(!confirm('Apakah Anda yakin ingin menghapus transaksi ini?')) {
                    e.preventDefault();
                }
            });
        });

        // Search focus shortcut (Ctrl+F)
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                e.preventDefault();
                document.querySelector('input[name="search"]').focus();
            }
        });
    </script>
</body>
</html>