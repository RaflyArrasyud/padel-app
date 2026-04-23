<?php
$host = 'sql308.infinityfree.com';
$db   = 'if0_41733091_padelapp';
$user = 'if0_41733091';
$pass = 'AMIHEA85a3Sx';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}

// Fungsi kirim email
function kirimEmail($to, $subject, $body) {
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: PadelApp <noreply@padelapp.com>\r\n";
    mail($to, $subject, $body, $headers);
}

// Fungsi generate kode booking
function generateKode() {
    return 'PDL-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
}
?>