<?php
define('DB_HOST', 'db');        // Docker service naam
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wachtwoord_manager');
define('ENCRYPT_KEY', 'verander_dit_naar_jouw_eigen_geheime_sleutel_32b');
define('GENERATOR_URL', 'http://generator:5000/genereer'); // Python microservice

session_set_cookie_params(['lifetime'=>0,'path'=>'/','httponly'=>true,'samesite'=>'Strict']);
session_start();

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host='.DB_HOST.';port=3306;dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    }
    return $pdo;
}

function encrypt(string $tekst): string {
    $iv  = random_bytes(16);
    $enc = openssl_encrypt($tekst, 'AES-256-CBC', ENCRYPT_KEY, 0, $iv);
    return base64_encode($iv . $enc);
}

function decrypt(string $data): string {
    $raw = base64_decode($data);
    $iv  = substr($raw, 0, 16);
    $enc = substr($raw, 16);
    return openssl_decrypt($enc, 'AES-256-CBC', ENCRYPT_KEY, 0, $iv);
}

function vereisLogin(): void {
    if (empty($_SESSION['ingelogd'])) { header('Location: index.php'); exit; }
}
