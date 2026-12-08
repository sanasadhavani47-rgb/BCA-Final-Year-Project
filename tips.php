```php
<?php
include "db.php";

// Skin type selected by user
$skin_type = isset($_GET['skin_type']) ? $_GET['skin_type'] : '';

if ($skin_type != '') {
    $sql = "SELECT * FROM tips WHERE skin_type = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $skin_type);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT * FROM tips";
    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Skin Care Tips</title>

    <style>

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background-color: #fff5f8;
        }

        h1 {
            text-align: center;
            color: #d14d72;
            margin-bottom: 30px;
        }

        .tips {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
        }

        .tip {
            width: 280px;
            background-color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .tip h2 {
            color: #d14d72;
            margin-top: 0;
        }

        .tip p {
            color: #555;
            line-height: 1.6;
        }

        .skin-type {
            display: inline-block;
            background-color: #f8d7e1;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .back {
            display: block;
            width: 120px;
            margin: 35px auto;
            padding: 12px;
            text-align: center;
            background-color: #d14d72;
            color: white;
            text-decoration: none;
            border-radius: 25px;
        }

    </style>

</head>

<body>

<h1>

<?php
if ($skin_type != '') {
    echo htmlspecialchars($skin_type) . " Skin Care Tips";
} else {
    echo "Skin Care Tips";
}
?>

</h1>

<div class="tips">

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>

    <div class="tip">

        <span class="skin-type">
            <?php echo htmlspecialchars($row['skin_type']); ?> Skin
        </span>

        <h2>
            <?php echo htmlspecialchars($row['title']); ?>
        </h2>

        <p>
            <?php echo htmlspecialchars($row['description']); ?>
        </p>

    </div>

<?php

    }

} else {

    echo "<p>No skincare tips found.</p>";

}

?>

</div>

<a href="index.php" class="back">
    Back to Home
</a>

</body>
</html>
```
