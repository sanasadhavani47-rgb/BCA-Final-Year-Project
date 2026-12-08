```php
<?php
include "db.php";

// Skin type selected by user
$skin_type = isset($_GET['skin_type']) ? $_GET['skin_type'] : '';

if ($skin_type != '') {
    $sql = "SELECT * FROM products WHERE skin_type = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $skin_type);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT * FROM products";
    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Skin Care Products</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff5f8;
            margin: 0;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #d14d72;
        }

        .products {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
        }

        .product {
            width: 250px;
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            text-align: center;
        }

        .product img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }

        .product h2 {
            color: #333;
        }

        .product p {
            color: #666;
        }

        .price {
            font-size: 20px;
            font-weight: bold;
            color: #d14d72;
        }

        .skin-type {
            display: inline-block;
            background: #f8d7e1;
            padding: 6px 12px;
            border-radius: 20px;
            margin-bottom: 10px;
        }

        .back {
            display: block;
            width: 120px;
            margin: 30px auto;
            padding: 12px;
            text-align: center;
            background: #d14d72;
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
        echo htmlspecialchars($skin_type) . " Skin Products";
    } else {
        echo "All Skin Care Products";
    }
    ?>
</h1>

<div class="products">

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

    <div class="product">

        <?php if (!empty($row['image'])) { ?>
            <img src="images/<?php echo htmlspecialchars($row['image']); ?>"
                 alt="<?php echo htmlspecialchars($row['name']); ?>">
        <?php } ?>

        <h2>
            <?php echo htmlspecialchars($row['name']); ?>
        </h2>

        <span class="skin-type">
            <?php echo htmlspecialchars($row['skin_type']); ?> Skin
        </span>

        <p>
            <?php echo htmlspecialchars($row['description']); ?>
        </p>

        <div class="price">
            ₹<?php echo htmlspecialchars($row['price']); ?>
        </div>

    </div>

<?php
    }

} else {
    echo "<p>No products found.</p>";
}

?>

</div>

<a href="index.php" class="back">Back to Home</a>

</body>
</html>
```
