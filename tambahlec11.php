<?php
$host = "localhost";
$userdb = "root";
$passdb = "";
$db = "bengkel_mobil";

$conn = mysqli_connect($host, $userdb, $passdb, $db);
if (!$conn) die("Koneksi gagal: " . mysqli_connect_error());

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plat     = mysqli_real_escape_string($conn, $_POST['plat_nomor']);
    $pemilik  = mysqli_real_escape_string($conn, $_POST['pemilik']);
    $merek    = mysqli_real_escape_string($conn, $_POST['merek']);
    $model    = mysqli_real_escape_string($conn, $_POST['model']);
    $servis   = mysqli_real_escape_string($conn, $_POST['jenis_servis']);
    $tanggal  = mysqli_real_escape_string($conn, $_POST['tanggal_masuk']);
    $status   = mysqli_real_escape_string($conn, $_POST['status']);
    $catatan  = mysqli_real_escape_string($conn, $_POST['catatan']);

    $sql = "INSERT INTO kendaraan (plat_nomor, pemilik, merek, model, jenis_servis, tanggal_masuk, status, catatan)
            VALUES ('$plat','$pemilik','$merek','$model','$servis','$tanggal','$status','$catatan')";

    if (mysqli_query($conn, $sql)) {
        header("Location: indexbengkel.php?added=1");
        exit();
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kendaraan Garasi Bray </title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600;700&family=Barlow+Condensed:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --orange: #ff0000;
            --orange-dark: #ff0000;
            --dark: #0d0d0d;
            --dark2: #141414;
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
            background-image: radial-gradient(ellipse at 20% 80%, rgba(255,107,0,0.05) 0%, transparent 50%);
        }
        header {
            background: var(--dark2);
            border-bottom: 2px solid var(--orange);
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 40px rgba(255,107,0,0.15);
        }
        .logo-area {
            display: flex; align-items: center; gap: 16px; padding: 14px 0;
        }
        .logo-icon {
            width: 50px; height: 50px; background: var(--orange); border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; font-weight: 900; color: #000; transform: skewX(-5deg);
        }
        .logo-text h1 { font-family: 'Bebas Neue', sans-serif; font-size: 28px; letter-spacing: 3px; line-height: 1; }
        .logo-text span { font-size: 11px; color: var(--orange); letter-spacing: 4px; text-transform: uppercase; font-weight: 600; }
        nav a {
            color: var(--text-muted); text-decoration: none;
            font-family: 'Barlow Condensed', sans-serif; font-size: 13px;
            font-weight: 600; letter-spacing: 2px; text-transform: uppercase;
            padding: 22px 20px; display: inline-block; border-bottom: 3px solid transparent; margin-bottom: -2px;
            transition: all 0.2s;
        }
        nav a:hover { color: var(--orange); border-bottom-color: var(--orange); }

        main {
            max-width: 800px;
            margin: 48px auto;
            padding: 0 24px;
        }

        .page-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 38px;
            letter-spacing: 4px;
            margin-bottom: 6px;
        }
        .page-title span { color: var(--orange); }
        .breadcrumb {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 32px;
        }
        .breadcrumb a { color: var(--orange); text-decoration: none; }

        .form-card {
            background: var(--dark3);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .form-card-header {
            background: var(--dark4);
            border-bottom: 1px solid var(--border);
            padding: 18px 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-card-header .header-icon {
            width: 36px; height: 36px;
            background: var(--orange);
            border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .form-card-header h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .form-body { padding: 28px; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full { grid-column: 1 / -1; }

        label {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        label span { color: var(--orange); }

        input[type="text"],
        input[type="date"],
        select,
        textarea {
            background: var(--dark2);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: var(--text);
            padding: 12px 16px;
            font-family: 'Barlow', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border 0.2s, box-shadow 0.2s;
            width: 100%;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(255,107,0,0.12);
        }

        select option { background: var(--dark3); }

        textarea { resize: vertical; min-height: 90px; }

        .plat-hint {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .form-footer {
            display: flex;
            gap: 12px;
            padding: 20px 28px;
            border-top: 1px solid var(--border);
            background: var(--dark4);
        }

        .btn-submit {
            background: var(--orange);
            color: #000;
            border: none;
            padding: 13px 28px;
            border-radius: 8px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-submit:hover {
            background: var(--orange-dark);
            box-shadow: 0 6px 20px rgba(255,107,0,0.35);
        }

        .btn-back {
            background: var(--dark5);
            color: var(--text);
            border: 1px solid var(--border);
            padding: 13px 24px;
            border-radius: 8px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: background 0.2s;
        }

        .btn-back:hover { background: var(--dark4); }

        .notif {
            display: flex; align-items: center; gap: 10px;
            padding: 14px 20px; border-radius: 8px; margin-bottom: 20px;
            font-size: 14px; font-weight: 600;
        }

        .notif.error {
            background: rgba(230,57,70,0.1);
            border: 1px solid rgba(230,57,70,0.25);
            color: var(--red);
        }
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
        <a href="indexbengkel.php">Dashboard</a>
        <a href="tambahlec11.php">Tambah Kendaraan</a>
    </nav>
</header>

<main>
    <div class="page-title">Tambah <span>Kendaraan</span></div>
    <div class="breadcrumb"><a href="indexbengkel.php">Dashboard</a> › Tambah Kendaraan</div>

    <?php if ($error): ?>
    <div class="notif error">⚠ <?php echo $error; ?></div>
    <?php endif; ?>

    <div class="form-card">
        <div class="form-card-header">
            <div class="header-icon">🔧</div>
            <h2>Form Data Kendaraan</h2>
        </div>
        <form method="POST">
            <div class="form-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Plat Nomor <span>*</span></label>
                        <input type="text" name="plat_nomor" placeholder="B 1234 XYZ" required>
                        <div class="plat-hint">Contoh: B 1234 XYZ</div>
                    </div>
                    <div class="form-group">
                        <label>Nama Pemilik <span>*</span></label>
                        <input type="text" name="pemilik" placeholder="Nama lengkap" required>
                    </div>
                    <div class="form-group">
                        <label>Merek <span>*</span></label>
                        <select name="merek" required>
                            <option value="">-- Pilih Merek --</option>
                            <option>Toyota</option>
                            <option>Honda</option>
                            <option>Suzuki</option>
                            <option>Mitsubishi</option>
                            <option>Daihatsu</option>
                            <option>Nissan</option>
                            <option>Hyundai</option>
                            <option>Kia</option>
                            <option>BMW</option>
                            <option>Mercedes-Benz</option>
                            <option>Isuzu</option>
                            <option>Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Model / Tipe <span>*</span></label>
                        <input type="text" name="model" placeholder="Avanza, Brio, dll" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Servis <span>*</span></label>
                        <select name="jenis_servis" required>
                            <option value="">-- Pilih Servis --</option>
                            <option>Ganti Oli</option>
                            <option>Tune Up</option>
                            <option>Rem & Kopling</option>
                            <option>AC Mobil</option>
                            <option>Kelistrikan</option>
                            <option>Body & Cat</option>
                            <option>Mesin Overhoul</option>
                            <option>Ban & Velg</option>
                            <option>Suspensi</option>
                            <option>Servis Umum</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Masuk <span>*</span></label>
                        <input type="date" name="tanggal_masuk" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Status <span>*</span></label>
                        <select name="status" required>
                            <option value="Menunggu">Menunggu</option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Catatan Tambahan</label>
                        <textarea name="catatan" placeholder="Keluhan pelanggan, permintaan khusus, dll..."></textarea>
                    </div>
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn-submit">Simpan Data</button>
                <a href="indexbengkel.php" class="btn-back">← Kembali</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>
