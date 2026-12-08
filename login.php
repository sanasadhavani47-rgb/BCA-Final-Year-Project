<?php

session_start();

include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$full_name = isset($_POST["full_name"])
    ? trim($_POST["full_name"])
    : "";

$contact = isset($_POST["contact"])
    ? trim($_POST["contact"])
    : "";


// Check empty fields
if ($full_name === "" || $contact === "") {
    die("Please enter all required details.");
}


// =========================================
// CHECK EMAIL OR CONTACT NUMBER
// =========================================

// If email is entered
if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {

    // Valid email
    $login_type = "email";

}
// If 10 digit mobile number is entered
elseif (preg_match("/^[0-9]{10}$/", $contact)) {

    // Valid mobile number
    $login_type = "mobile";

}
// Invalid input
else {

    die("Please enter a valid email address or 10-digit contact number.");

}


// =========================================
// SAVE USER IN DATABASE
// =========================================

$sql = "INSERT INTO users (full_name, contact) VALUES (?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $full_name,
    $contact
);


// =========================================
// SAVE DATA
// =========================================

if (mysqli_stmt_execute($stmt)) {

    // Get newly created user ID
    $user_id = mysqli_insert_id($conn);


    // Store login information in session
    $_SESSION["user_id"] = $user_id;
    $_SESSION["full_name"] = $full_name;
    $_SESSION["contact"] = $contact;


    mysqli_stmt_close($stmt);
    mysqli_close($conn);


    // Redirect to website
    header("Location: index.php");
    exit;

} else {

    $error = mysqli_stmt_error($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    die("Error saving user: " . $error);
}

?>
