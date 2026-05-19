<?php
$host = "localhost";
$userdb = "root";
$passdb = "";
$db = "bengkel_mobil";

$conn = mysqli_connect($host, $userdb, $passdb, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$query = mysqli_query($conn, "SELECT * FROM kendaraan ORDER BY id DESC");

if (isset($_GET['deleted'])) {
    $notif = "<div class='notif success'><i>✓</i> Data berhasil dihapus!</div>";
}
if (isset($_GET['added'])) {
    $notif = "<div class='notif success'><i>✓</i> Data berhasil ditambahkan!</div>";
}
if (isset($_GET['updated'])) {
    $notif = "<div class='notif success'><i>✓</i> Data berhasil diperbarui!</div>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garasi Bray</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600;700&family=Barlow+Condensed:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --orange: #ff0000;
            --orange-dark: #fd0909;
            --orange-glow: rgba(255,107,0,0.18);
            --dark: #000000;
            --dark2: #000000;
            --dark3: #1c1c1c;
            --dark4: #242424;
            --dark5: #2e2e2e;
            --text: #e8e8e8;
            --text-muted: #888;
            --red: #e63946;
            --green: #2ec4b6;
            --border: rgba(255,255,255,0.07);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--dark);
            color: var(--text);
            font-family: 'Barlow', sans-serif;
            min-height: 100vh;
            background-image:
                radial-gradient(ellipse at 80% 10%, rgba(255, 0, 0, 0.85) 0%, transparent 50%);
        }

        /* === HEADER === */
        header {
            background: var(--dark2);
            border-bottom: 2px solid var(--orange);
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 40px rgba(255,107,0,0.15);
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 14px 0;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: var(--orange);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 900;
            color: #000;
            transform: skewX(-5deg);
            letter-spacing: -1px;
        }

        .logo-text h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 28px;
            letter-spacing: 3px;
            color: #fff;
            line-height: 1;
        }

        .logo-text span {
            font-size: 11px;
            color: var(--orange);
            letter-spacing: 4px;
            text-transform: uppercase;
            font-weight: 600;
        }

        nav {
            display: flex;
            gap: 0;
        }

        nav a {
            color: var(--text-muted);
            text-decoration: none;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 22px 20px;
            transition: all 0.2s;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
        }

        nav a:hover, nav a.active {
            color: var(--orange);
            border-bottom-color: var(--orange);
        }

        /* === HERO STRIP === */
        .hero-strip {
            background: linear-gradient(90deg, var(--orange) 0%, var(--orange-dark) 100%);
            padding: 10px 40px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .hero-strip .tag {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 14px;
            letter-spacing: 3px;
            color: rgba(0,0,0,0.5);
        }

        .hero-strip .sep {
            width: 1px;
            height: 14px;
            background: rgba(0,0,0,0.3);
        }

        .hero-strip .live {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #000;
        }

        .live-dot {
            width: 8px; height: 8px;
            background: #00ff88;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        /* === MAIN === */
        main {
            padding: 36px 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* === STATS === */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 36px;
        }

        .stat-card {
            background: var(--dark3);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px 24px;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s;
        }

        .stat-card:hover { transform: translateY(-2px); }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 3px; height: 100%;
            background: var(--orange);
        }

        .stat-card .stat-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .stat-card .stat-value {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 38px;
            letter-spacing: 1px;
            color: #fff;
            line-height: 1;
        }

        .stat-card .stat-icon {
            position: absolute;
            right: 16px; top: 50%;
            transform: translateY(-50%);
            font-size: 38px;
            opacity: 0.08;
        }

        /* === TABLE AREA === */
        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 20px;
        }

        .table-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 26px;
            letter-spacing: 3px;
            color: #fff;
        }

        .table-title span {
            color: var(--orange);
        }

        .search-bar {
            flex: 1;
            max-width: 320px;
            position: relative;
        }

        .search-bar input {
            width: 100%;
            background: var(--dark3);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            padding: 10px 16px 10px 38px;
            font-family: 'Barlow', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border 0.2s;
        }

        .search-bar input:focus { border-color: var(--orange); }
        .search-bar input::placeholder { color: var(--text-muted); }

        .search-bar .search-icon {
            position: absolute;
            left: 12px; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 15px;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--orange);
            color: #000;
            text-decoration: none;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 11px 22px;
            border-radius: 8px;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-add:hover {
            background: var(--orange-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(255,107,0,0.35);
        }

        /* === TABLE === */
        .table-wrap {
            background: var(--dark3);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--dark4);
            border-bottom: 2px solid var(--orange);
        }

        thead th {
            padding: 14px 18px;
            text-align: left;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--orange);
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--dark4); }

        tbody td {
            padding: 14px 18px;
            font-size: 14px;
            color: var(--text);
            vertical-align: middle;
        }

        .no-badge {
            background: var(--dark5);
            border: 1px solid var(--border);
            color: var(--text-muted);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 13px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 4px;
            letter-spacing: 1px;
        }

        .plat-badge {
            background: var(--dark2);
            border: 1.5px solid var(--orange);
            color: #fff;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 14px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 5px;
            letter-spacing: 2px;
            display: inline-block;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .status-badge.proses {
            background: rgba(255,107,0,0.15);
            color: var(--orange);
            border: 1px solid rgba(255,107,0,0.3);
        }

        .status-badge.selesai {
            background: rgba(46,196,182,0.12);
            color: var(--green);
            border: 1px solid rgba(46,196,182,0.25);
        }

        .status-badge.menunggu {
            background: rgba(255,255,255,0.06);
            color: var(--text-muted);
            border: 1px solid var(--border);
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255,107,0,0.12);
            color: var(--orange);
            border: 1px solid rgba(255,107,0,0.25);
            text-decoration: none;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 6px 13px;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .btn-edit:hover {
            background: var(--orange);
            color: #000;
        }

        .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(230,57,70,0.1);
            color: var(--red);
            border: 1px solid rgba(230,57,70,0.2);
            text-decoration: none;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 6px 13px;
            border-radius: 6px;
            transition: all 0.2s;
            cursor: pointer;
            background-color: rgba(230,57,70,0.1);
        }

        .btn-delete:hover {
            background: var(--red);
            color: #fff;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .empty-state .empty-icon {
            font-size: 56px;
            margin-bottom: 14px;
            opacity: 0.4;
        }

        .empty-state p { font-size: 15px; }

        /* === NOTIF === */
        .notif {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 600;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .notif.success {
            background: rgba(46,196,182,0.12);
            border: 1px solid rgba(46,196,182,0.3);
            color: var(--green);
        }

        /* === MODAL === */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.75);
            z-index: 999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.active { display: flex; }

        .modal-box {
            background: var(--dark3);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 32px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            border-top: 3px solid var(--red);
        }

        .modal-box .modal-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .modal-box h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 24px;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .modal-box p {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .btn-cancel {
            background: var(--dark5);
            color: var(--text);
            border: 1px solid var(--border);
            padding: 10px 24px;
            border-radius: 8px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-cancel:hover { background: var(--dark4); }

        .btn-confirm-delete {
            background: var(--red);
            color: #fff;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-confirm-delete:hover { background: #c62f3b; }

        footer {
            text-align: center;
            padding: 30px;
            color: var(--text-muted);
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            border-top: 1px solid var(--border);
            margin-top: 40px;
        }

        footer span { color: var(--orange); }
    </style>
</head>
<body>

<header>
    <div class="logo-area">
        <div class="logo-icon">GB</div>
        <div class="logo-text">
            <h1>Garasi Bray</h1>
            <span>Auto Repair Management</span>
        </div>
    </div>
    <nav>
        <a href="indexbengkel.php" class="active">Dashboard</a>
        <a href="tambahlec11.php">Tambah Kendaraan</a>
    </nav>
</header>

<div class="hero-strip">
    <span class="tag">System Status</span>
    <div class="sep"></div>
    <div class="live"><div class="live-dot"></div> Bengkel Online</div>
    <div class="sep"></div>
    <span class="tag"><?php date_default_timezone_set('Asia/Jakarta'); echo date('d F Y — H:i'); ?> WIB</span>
</div>

<main>
    <?php
    $total = mysqli_num_rows($query);
    mysqli_data_seek($query, 0);

    $proses = $selesai = $menunggu = 0;
    $rows = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $rows[] = $row;
        if (isset($row['status'])) {
            if ($row['status'] == 'Proses') $proses++;
            elseif ($row['status'] == 'Selesai') $selesai++;
            else $menunggu++;
        }
    }
    ?>

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-label">Total Kendaraan</div>
            <div class="stat-value"><?php echo $total; ?></div>
            <div class="stat-icon">🚗</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Dalam Proses</div>
            <div class="stat-value"><?php echo $proses; ?></div>
            <div class="stat-icon">🔧</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Selesai</div>
            <div class="stat-value"><?php echo $selesai; ?></div>
            <div class="stat-icon">✅</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Menunggu</div>
            <div class="stat-value"><?php echo $menunggu; ?></div>
            <div class="stat-icon">⏳</div>
        </div>
    </div>

    <?php if (isset($notif)) echo $notif; ?>

    <!-- TABLE -->
    <div class="table-header">
        <div class="table-title">Data <span>Kendaraan</span></div>
        <div class="search-bar">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchInput" placeholder="Cari plat, nama, merek...">
        </div>
        <a href="tambahlec11.php" class="btn-add">＋ Tambah Kendaraan</a>
    </div>

    <div class="table-wrap">
        <table id="mainTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Plat Nomor</th>
                    <th>Pemilik</th>
                    <th>Merek / Model</th>
                    <th>Jenis Servis</th>
                    <th>Tanggal Masuk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($rows) == 0): ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <div class="empty-icon">🔩</div>
                            <p>Belum ada data kendaraan. Mulai tambahkan!</p>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($rows as $i => $row): ?>
                <tr>
                    <td><span class="no-badge"><?php echo $i+1; ?></span></td>
                    <td><span class="plat-badge"><?php echo htmlspecialchars($row['plat_nomor']); ?></span></td>
                    <td><?php echo htmlspecialchars($row['pemilik']); ?></td>
                    <td><?php echo htmlspecialchars($row['merek']) . ' ' . htmlspecialchars($row['model']); ?></td>
                    <td><?php echo htmlspecialchars($row['jenis_servis']); ?></td>
                    <td><?php echo htmlspecialchars($row['tanggal_masuk']); ?></td>
                    <td>
                        <?php
                        $s = $row['status'] ?? 'Menunggu';
                        $cls = strtolower($s);
                        $dot = $s=='Proses' ? '🔧' : ($s=='Selesai' ? '✓' : '•');
                        echo "<span class='status-badge $cls'>$dot $s</span>";
                        ?>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="editlec11.php?id=<?php echo $row['id']; ?>" class="btn-edit">✏ Edit</a>
                            <button class="btn-delete" onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['plat_nomor']); ?>')">🗑 Hapus</button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- MODAL DELETE -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">⚠️</div>
        <h3>Hapus Kendaraan?</h3>
        <p id="deleteInfo">Data kendaraan dengan plat ini akan dihapus permanen.</p>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Batal</button>
            <a id="confirmBtn" href="#" class="btn-confirm-delete">Ya, Hapus</a>
        </div>
    </div>
</div>

<footer>
    2026 <span>Garasi Bray</span> 
</footer>

<script>
    // Search
    document.getElementById('searchInput').addEventListener('input', function() {
        const val = this.value.toLowerCase();
        const rows = document.querySelectorAll('#mainTable tbody tr');
        rows.forEach(r => {
            r.style.display = r.textContent.toLowerCase().includes(val) ? '' : 'none';
        });
    });

    // Delete modal
    function confirmDelete(id, plat) {
        document.getElementById('deleteInfo').textContent = 'Kendaraan dengan plat ' + plat + ' akan dihapus permanen.';
        document.getElementById('confirmBtn').href = 'hapuslec11.php?id=' + id;
        document.getElementById('deleteModal').classList.add('active');
    }

    function closeModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // Auto hide notif
    setTimeout(() => {
        const n = document.querySelector('.notif');
        if (n) n.style.opacity = '0', n.style.transition = 'opacity 0.5s', setTimeout(() => n.remove(), 500);
    }, 3500);
</script>
</body>
</html>
