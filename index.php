<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "iot_db";

// Koneksi database
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB connection failed"]));
}

// Baca JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['temperature']) || !isset($data['humidity'])) {
    echo json_encode(["status" => "error", "message" => "Invalid data"]);
    exit;
}

$temperature = $conn->real_escape_string($data['temperature']);
$humidity    = $conn->real_escape_string($data['humidity']);

$sql = "INSERT INTO sensor_dht22 (temperature, humidity) VALUES ('$temperature', '$humidity')";

if ($conn->query($sql) === TRUE) {
    echo json_encode([
        "status" => "success",
        "message" => "Data saved",
        "data" => $data
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Insert failed"
    ]);
}

$conn->close();
?>
