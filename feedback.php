<?php

session_start();

include "db.php";


// User must be logged in
if (!isset($_SESSION["user_id"])) {

    die("Please login before submitting feedback.");

}


$user_id = $_SESSION["user_id"];

$customer_name = isset($_SESSION["full_name"])
    ? $_SESSION["full_name"]
    : "Customer";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");
    exit;

}


$rating = isset($_POST["rating"])
    ? intval($_POST["rating"])
    : 0;

$feedback_text = isset($_POST["feedback_text"])
    ? trim($_POST["feedback_text"])
    : "";


// Validate rating
if ($rating < 1 || $rating > 5) {

    die("Please select a valid rating.");

}


// Validate feedback
if ($feedback_text === "") {

    die("Please enter your feedback.");

}


// Save feedback
$sql = "
    INSERT INTO feedback
    (
        user_id,
        customer_name,
        rating,
        feedback_text
    )
    VALUES (?, ?, ?, ?)
";


$stmt = mysqli_prepare($conn, $sql);


if (!$stmt) {

    die(
        "Database error: "
        . mysqli_error($conn)
    );

}


mysqli_stmt_bind_param(
    $stmt,
    "isis",
    $user_id,
    $customer_name,
    $rating,
    $feedback_text
);


if (mysqli_stmt_execute($stmt)) {

    echo "
    <!DOCTYPE html>
    <html>
    <head>

        <title>Feedback Submitted</title>

        <link
            rel='stylesheet'
            href='css/style.css'
        >

    </head>

    <body>

        <div
            style='
                max-width:600px;
                margin:100px auto;
                text-align:center;
                padding:40px;
            '
        >

            <h1>
                💌 Thank You!
            </h1>

            <h2>
                Your feedback has been submitted successfully.
            </h2>

            <p>
                We really appreciate your feedback,
                $customer_name!
            </p>

            <br>

            <a
                href='index.php'
                class='submit-btn'
            >
                Continue Shopping
            </a>

        </div>

    </body>
    </html>
    ";

} else {

    die(
        "Feedback could not be saved: "
        . mysqli_stmt_error($stmt)
    );

}


mysqli_stmt_close($stmt);

mysqli_close($conn);

?>