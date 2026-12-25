<?php

session_start();


$conn = new mysqli(
    "localhost",
    "root",
    "",
    "beautyhub_db"
);


if ($conn->connect_error) {

    die(
        "Database connection failed: "
        . $conn->connect_error
    );

}


$review_id = isset($_GET['review_id'])
    ? (int)$_GET['review_id']
    : 0;


if ($review_id <= 0) {

    header("Location: admin_reviews.php");

    exit;

}


/* =========================
   DELETE REVIEW
========================= */

$sql = "DELETE FROM reviews
        WHERE review_id = ?";


$stmt = $conn->prepare($sql);


$stmt->bind_param(
    "i",
    $review_id
);


if ($stmt->execute()) {

    header(
        "Location: admin_reviews.php?deleted=1"
    );

    exit;

} else {

    echo "Unable to delete review.";

}


$stmt->close();

$conn->close();

?>