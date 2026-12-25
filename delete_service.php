<?php

session_start();

$conn = new mysqli("localhost", "root", "", "beautyhub_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


$service_id = isset($_GET['service_id'])
    ? (int)$_GET['service_id']
    : 0;


if ($service_id <= 0) {

    header("Location: admin_services.php");
    exit;

}


/* =========================
   DELETE SERVICE
========================= */

$sql = "DELETE FROM services
        WHERE service_id = ?";


$stmt = $conn->prepare($sql);


$stmt->bind_param(
    "i",
    $service_id
);


if ($stmt->execute()) {

    header("Location: admin_services.php?deleted=1");
    exit;

} else {

    echo "Unable to delete service.";

}


$stmt->close();

$conn->close();

?>