<?php

function url($path = '') {
    static $routes = [
        ''                   => '',
        'login'              => 'login.php',
        'logout'             => 'logout.php',
        'dashboard'          => 'pages/dashboard.php',
        'permohonan'         => 'pages/permohonan/list.php',
        'permohonan/tambah'  => 'pages/permohonan/add.php',
        'verifikasi'         => 'pages/verifikasi/list.php',
        'master/izin'        => 'pages/master/izin.php',
        'master/persyaratan' => 'pages/master/persyaratan.php',
        'master/sinonim'     => 'pages/master/sinonim.php',
        'master/kriteria'    => 'pages/master/kriteria.php',
        'topsis'             => 'pages/topsis/run.php',
        'users'              => 'pages/users/list.php',
        'profil'             => 'pages/profil.php',
        'laporan/permohonan' => 'pages/laporan/permohonan.php',
        'laporan/topsis'     => 'pages/laporan/topsis.php',
        'laporan/audit'      => 'pages/laporan/audit.php',
        'tentang-kami'       => 'pages/public/tentang.php',
        'algoritma'          => 'pages/public/algoritma.php',
        'api/persyaratan'    => 'api/get_persyaratan.php',
    ];

    $cleanPath = ltrim($path, '/');

    // Dynamic route: permohonan/detail/{id}
    if (preg_match('#^permohonan/detail/(\d+)$#', $cleanPath, $m)) {
        return BASE_URL . 'pages/permohonan/detail.php?id=' . $m[1];
    }

    if (isset($routes[$cleanPath])) {
        return BASE_URL . $routes[$cleanPath];
    }

    return BASE_URL . $cleanPath;
}

function redirect($path = '') {
    header("Location: " . url($path));
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login');
    }
}

function requireRole($roles) {
    requireLogin();
    if (!in_array($_SESSION['user_role'], (array)$roles)) {
        setFlashMessage('danger', 'Anda tidak memiliki akses ke halaman tersebut.');
        redirect('dashboard');
    }
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

function validateCsrf() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return true;
    $token = $_POST['csrf_token'] ?? '';
    if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Invalid CSRF token');
    }
    return true;
}

function getClientIP() {
    $ip = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

function logAudit($actor, $aksi, $target = null, $detail = null) {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("INSERT INTO audit_log (actor, aksi, target, detail, ip) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$actor, $aksi, $target, $detail, getClientIP()]);
}

function encryptData($data) {
    $method = 'AES-256-CBC';
    $key = hash('sha256', ENCRYPTION_KEY, true);
    $iv = random_bytes(16);
    $encrypted = openssl_encrypt($data, $method, $key, 0, $iv);
    return base64_encode($iv . '::' . $encrypted);
}

function decryptData($data) {
    $method = 'AES-256-CBC';
    $key = hash('sha256', ENCRYPTION_KEY, true);
    $decoded = base64_decode($data);

    // Support legacy format (tanpa IV terpisah)
    if (strpos($decoded, '::') === false) {
        $iv = substr(hash('sha256', ENCRYPTION_KEY), 0, 16);
        return openssl_decrypt($data, $method, hash('sha256', ENCRYPTION_KEY), 0, $iv);
    }

    [$iv, $encrypted] = explode('::', $decoded, 2);
    return openssl_decrypt($encrypted, $method, $key, 0, $iv);
}

function hashNIK($nik) {
    return hash(HASH_ALGO, $nik);
}

function maskNIK($nik) {
    if (strlen($nik) < 16) return $nik;
    return substr($nik, 0, 6) . '****' . substr($nik, -6);
}

function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, $precision) . ' ' . $units[$pow];
}

function formatTanggal($date, $format = 'd/m/Y H:i') {
    return date($format, strtotime($date));
}

function generateFileName($originalName) {
    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
    return uniqid() . '_' . time() . '.' . $ext;
}

function validateFileExtension($filename, $allowedExtensions) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowedExtensions);
}

function setFlashMessage($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = [
            'type' => $_SESSION['flash_type'],
            'message' => $_SESSION['flash_message']
        ];
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

function levenshteinSimilarity($str1, $str2) {
    $str1 = strtolower($str1);
    $str2 = strtolower($str2);

    $len1 = strlen($str1);
    $len2 = strlen($str2);
    $maxLen = max($len1, $len2);

    if ($maxLen == 0) return 100;

    $distance = levenshtein($str1, $str2);
    $similarity = (1 - ($distance / $maxLen)) * 100;

    return round($similarity, 2);
}

function similarText($str1, $str2) {
    similar_text(strtolower($str1), strtolower($str2), $percent);
    return round($percent, 2);
}

function fuzzyMatch($filename, $keywords, $threshold = 70) {
    $filename = strtolower(pathinfo($filename, PATHINFO_FILENAME));
    $filename = preg_replace('/[^a-z0-9 ]/', ' ', $filename);

    $bestMatch = ['keyword' => '', 'similarity' => 0];

    foreach ($keywords as $keyword) {
        $keyword_lower = strtolower($keyword);

        if (strpos($filename, $keyword_lower) !== false) {
            $bestMatch = ['keyword' => $keyword, 'similarity' => 100];
            break;
        }

        $similarity = similarText($filename, $keyword_lower);

        if ($similarity > $bestMatch['similarity']) {
            $bestMatch = ['keyword' => $keyword, 'similarity' => $similarity];
        }
    }

    if ($bestMatch['similarity'] >= $threshold) {
        return $bestMatch;
    }

    return null;
}

function calculateKelengkapan($permohonan_id) {
    $db = Database::getInstance()->getConnection();

    $stmt = $db->prepare("
        SELECT
            COUNT(*) as total_wajib,
            SUM(CASE WHEN pf.id IS NOT NULL THEN 1 ELSE 0 END) as terpenuhi
        FROM master_persyaratan mp
        INNER JOIN permohonan p ON p.izin_id = mp.izin_id
        LEFT JOIN permohonan_file pf ON pf.permohonan_id = p.id AND pf.persyaratan_id = mp.id
        WHERE p.id = ? AND mp.wajib = 1
    ");
    $stmt->execute([$permohonan_id]);
    $result = $stmt->fetch();

    if ($result['total_wajib'] == 0) return 0;

    return round(($result['terpenuhi'] / $result['total_wajib']) * 100, 2);
}

function calculateRasioFuzzyMatch($permohonan_id) {
    $db = Database::getInstance()->getConnection();

    $stmt = $db->prepare("
        SELECT
            COUNT(*) as total_file,
            SUM(CASE WHEN hasil_verifikasi = 'pass' THEN 1 ELSE 0 END) as pass_count
        FROM permohonan_file
        WHERE permohonan_id = ? AND hasil_verifikasi IN ('pass', 'fail')
    ");
    $stmt->execute([$permohonan_id]);
    $result = $stmt->fetch();

    if ($result['total_file'] == 0) return 0;

    return round(($result['pass_count'] / $result['total_file']) * 100, 2);
}

function calculateTemuanCount($permohonan_id) {
    $db = Database::getInstance()->getConnection();

    $stmt = $db->prepare("
        SELECT COUNT(*) as temuan
        FROM permohonan_file
        WHERE permohonan_id = ? AND (hasil_verifikasi = 'fail' OR persyaratan_id IS NULL)
    ");
    $stmt->execute([$permohonan_id]);
    $result = $stmt->fetch();

    return (int)$result['temuan'];
}

function calculateUsiaBerkas($tanggal_unggah) {
    $now = new DateTime();
    $upload = new DateTime($tanggal_unggah);
    $interval = $now->diff($upload);
    return $interval->days;
}

function getStatusBadge($status) {
    $badges = [
        'baru' => 'badge bg-info',
        'verifikasi' => 'badge bg-warning',
        'revisi' => 'badge bg-danger',
        'selesai' => 'badge bg-success'
    ];
    return $badges[$status] ?? 'badge bg-secondary';
}

function getStatusLabel($status) {
    $labels = [
        'baru' => 'Baru',
        'verifikasi' => 'Dalam Verifikasi',
        'revisi' => 'Perlu Revisi',
        'selesai' => 'Selesai'
    ];
    return $labels[$status] ?? 'Unknown';
}

function importCSV($file, $callback) {
    $handle = fopen($file, 'r');
    if (!$handle) return false;

    $header = fgetcsv($handle);
    $results = ['success' => 0, 'errors' => []];

    while (($row = fgetcsv($handle)) !== false) {
        $data = array_combine($header, $row);
        try {
            $callback($data);
            $results['success']++;
        } catch (Exception $e) {
            $results['errors'][] = $e->getMessage();
        }
    }

    fclose($handle);
    return $results;
}
