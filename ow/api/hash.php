<?php
$data = json_decode(file_get_contents('php://input'), true);
$hashes = [];
foreach ($data['passwords'] as $pass) {
    $hashes[] = password_hash($pass, PASSWORD_DEFAULT);
}
echo json_encode(['hashes' => $hashes]);
?>