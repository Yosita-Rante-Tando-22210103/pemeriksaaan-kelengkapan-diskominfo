<?php
$pageTitle = 'Akses Ditolak';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(160deg, #f8fafc, #e2e8f0);
            color: #1f2937;
        }

        .panel {
            width: 100%;
            max-width: 560px;
            text-align: center;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.12);
            padding: 36px;
        }

        .lock {
            width: 72px;
            height: 72px;
            margin: 0 auto 18px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 2rem;
            font-weight: bold;
        }

        h1 {
            margin: 0 0 12px;
            font-size: 1.8rem;
        }

        p {
            margin: 0;
            line-height: 1.7;
            color: #4b5563;
        }

        .spacer {
            margin-top: 14px;
        }

        .button {
            display: inline-block;
            margin-top: 24px;
            padding: 12px 18px;
            border-radius: 12px;
            background: #111827;
            color: #ffffff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="panel" role="alert" aria-live="polite">
        <div class="lock">!</div>
        <h1>Akses Ditolak</h1>
        <p>
            Anda tidak memiliki izin untuk melihat isi folder ini.
            Akses ke <strong>/uploads/</strong> dibatasi untuk menjaga keamanan file sistem.
        </p>
        <p class="spacer">
            Folder ini tidak menampilkan daftar file atau konten internal.
        </p>
        <a class="button" href="../index.php">Kembali ke Aplikasi</a>
    </div>
</body>
</html>
