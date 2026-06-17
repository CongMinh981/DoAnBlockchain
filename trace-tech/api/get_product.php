<?php
include("../config/database.php");

function createHash($data, $prev_hash) {
    return hash('sha256', $data.$prev_hash);
}

$product_code = $_POST['code'];
$data = $_POST['data'];

$prev = $conn->query("SELECT hash FROM blockchain ORDER BY id DESC LIMIT 1");
$prev_hash = ($prev->num_rows > 0) ? $prev->fetch_assoc()['hash'] : "GENESIS";

$hash = createHash($data,$prev_hash);

$stmt = $conn->prepare("
INSERT INTO blockchain(product_code,data,previous_hash,hash,created_at)
VALUES (?,?,?,?,NOW())
");

$stmt->bind_param("ssss",$product_code,$data,$prev_hash,$hash);
$stmt->execute();

echo "Block created";