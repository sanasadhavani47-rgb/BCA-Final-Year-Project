<?php

session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}


/* =========================================
   GET FORM DATA
========================================= */

$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");


/* =========================================
   GET LOGGED-IN USER INFORMATION
========================================= */

$user_id = $_SESSION["user_id"] ?? NULL;
$customer_name = $_SESSION["full_name"] ?? "";
$contact = $_SESSION["contact"] ?? "";


/* =========================================
   CHECK LOGIN
========================================= */

if ($user_id === NULL || $customer_name === "") {

    echo "<script>
            alert('Please login before sending a message.');
            window.location.href='index.php';
          </script>";

    exit;
}


/* =========================================
   VALIDATION
========================================= */

if ($subject === "" || $message === "") {

    echo "<script>
            alert('Please fill all required fields.');
            window.location.href='index.php';
          </script>";

    exit;
}


/* =========================================
   INSERT CONTACT MESSAGE
========================================= */

$sql = "INSERT INTO contact_messages
        (user_id, customer_name, contact, subject, message)
        VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);


if (!$stmt) {

    die("Database Error: " . mysqli_error($conn));

}


mysqli_stmt_bind_param(
    $stmt,
    "issss",
    $user_id,
    $customer_name,
    $contact,
    $subject,
    $message
);


/* =========================================
   EXECUTE
========================================= */

if (mysqli_stmt_execute($stmt)) {

    echo "<script>
            alert('Your message has been sent successfully! 🚀');
            window.location.href='index.php';
          </script>";

} else {

    echo "<script>
            alert('Message could not be saved. Please try again.');
            window.location.href='index.php';
          </script>";

}


/* =========================================
   CLOSE
========================================= */

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>