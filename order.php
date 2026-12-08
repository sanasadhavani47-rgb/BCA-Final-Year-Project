<?php

session_start();

include "db.php";


// ==========================================
// CHECK LOGIN
// ==========================================

if (!isset($_SESSION["user_id"])) {
    die("Please login before placing an order.");
}


// ==========================================
// CHECK REQUEST
// ==========================================

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request.");
}


// ==========================================
// USER DATA
// ==========================================

$user_id = $_SESSION["user_id"];

$customer_name = isset($_SESSION["full_name"])
    ? $_SESSION["full_name"]
    : "Customer";


// ==========================================
// ORDER DATA
// ==========================================

$address = isset($_POST["address"])
    ? trim($_POST["address"])
    : "";

$payment_method = isset($_POST["payment_method"])
    ? trim($_POST["payment_method"])
    : "";

$total_amount = isset($_POST["total_amount"])
    ? floatval($_POST["total_amount"])
    : 0;


// ==========================================
// CART DATA
// ==========================================

$cart_items_json = isset($_POST["cart_items"])
    ? $_POST["cart_items"]
    : "";

$cart_items = json_decode($cart_items_json, true);


// ==========================================
// VALIDATION
// ==========================================

if (
    $address == "" ||
    $payment_method == "" ||
    $total_amount <= 0
) {
    die("Please provide valid order details.");
}

if (
    !is_array($cart_items) ||
    count($cart_items) == 0
) {
    die("Your cart is empty.");
}


// ==========================================
// START TRANSACTION
// ==========================================

mysqli_begin_transaction($conn);

try {

    // ======================================
    // SAVE ORDER
    // ======================================

    $sql = "
        INSERT INTO orders
        (
            user_id,
            customer_name,
            address,
            payment_method,
            total_amount
        )
        VALUES (?, ?, ?, ?, ?)
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        throw new Exception(
            "Database error: " . mysqli_error($conn)
        );
    }

    mysqli_stmt_bind_param(
        $stmt,
        "isssd",
        $user_id,
        $customer_name,
        $address,
        $payment_method,
        $total_amount
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception(
            "Order could not be saved: "
            . mysqli_stmt_error($stmt)
        );
    }

    // Get Order ID
    $order_id = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);


    // ======================================
    // SAVE ORDER ITEMS
    // ======================================

    $itemSql = "
        INSERT INTO order_items
        (
            order_id,
            product_id,
            product_name,
            quantity,
            price,
            subtotal
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ";

    $itemStmt = mysqli_prepare(
        $conn,
        $itemSql
    );

    if (!$itemStmt) {
        throw new Exception(
            "Order item database error: "
            . mysqli_error($conn)
        );
    }


    $calculated_total = 0;


    foreach ($cart_items as $item) {

        $product_id = isset($item["product_id"])
            ? intval($item["product_id"])
            : 0;

        $product_name = isset($item["product_name"])
            ? trim($item["product_name"])
            : "";

        $price = isset($item["price"])
            ? floatval($item["price"])
            : 0;

        $quantity = isset($item["quantity"])
            ? intval($item["quantity"])
            : 1;

        $subtotal = $price * $quantity;


        // Validate item
        if (
            $product_id <= 0 ||
            $product_name == "" ||
            $price <= 0 ||
            $quantity <= 0
        ) {
            continue;
        }


        $calculated_total += $subtotal;


        // Save item
        mysqli_stmt_bind_param(
            $itemStmt,
            "iisidd",
            $order_id,
            $product_id,
            $product_name,
            $quantity,
            $price,
            $subtotal
        );


        if (!mysqli_stmt_execute($itemStmt)) {

            throw new Exception(
                "Product could not be saved: "
                . mysqli_stmt_error($itemStmt)
            );

        }
    }


    mysqli_stmt_close($itemStmt);


    // ======================================
    // CHECK TOTAL
    // ======================================

    if ($calculated_total <= 0) {

        throw new Exception(
            "Invalid cart total."
        );

    }


    // ======================================
    // COMMIT
    // ======================================

    mysqli_commit($conn);


} catch (Exception $e) {

    mysqli_rollback($conn);

    die(
        "Order failed.<br><br>" .
        htmlspecialchars($e->getMessage())
    );

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Order Successful | S.S Skincare
    </title>


    <style>

        body {

            margin: 0;

            padding: 60px 20px;

            font-family: Arial, sans-serif;

            background: #fff5f8;

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

        }


        .success-box {

            background: white;

            width: 90%;

            max-width: 550px;

            padding: 40px;

            border-radius: 20px;

            text-align: center;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,0.15);

        }


        .success-icon {

            font-size: 65px;

            margin-bottom: 10px;

        }


        h1 {

            color: #d14d72;

            margin-bottom: 10px;

        }


        .message {

            color: #555;

            font-size: 16px;

            line-height: 1.6;

        }


        .order-details {

            margin-top: 25px;

            padding: 20px;

            background: #fff5f8;

            border-radius: 12px;

            text-align: left;

        }


        .order-details p {

            margin: 10px 0;

            line-height: 1.5;

        }


        .order-details strong {

            color: #d14d72;

        }


        .product-list {

            margin-top: 15px;

            padding-top: 10px;

            border-top: 1px solid #ddd;

        }


        .product-row {

            display: flex;

            justify-content: space-between;

            gap: 10px;

            padding: 8px 0;

            border-bottom: 1px solid #eee;

        }


        .product-name {

            flex: 1;

        }


        .product-qty {

            white-space: nowrap;

            font-weight: bold;

        }


        .product-price {

            white-space: nowrap;

            font-weight: bold;

        }


        .total-row {

            margin-top: 15px;

            padding-top: 12px;

            border-top: 2px solid #d14d72;

            font-size: 18px;

            font-weight: bold;

        }


        /* ==================================
           BUTTON CONTAINER
           ================================== */

        .button-container {

            margin-top: 25px;

            display: flex;

            justify-content: center;

            gap: 12px;

            flex-wrap: wrap;

        }


        /* ==================================
           COMMON BUTTON
           ================================== */

        .back-btn,
        .feedback-btn {

            display: inline-block;

            padding: 13px 25px;

            color: white;

            text-decoration: none;

            border-radius: 25px;

            font-weight: bold;

            transition: 0.3s;

        }


        /* Continue Shopping */

        .back-btn {

            background: #d14d72;

        }


        .back-btn:hover {

            background: #b83c5e;

        }


        /* Give Feedback */

        .feedback-btn {

            background: #8e6bbf;

        }


        .feedback-btn:hover {

            background: #73539f;

        }

    </style>

</head>


<body>


<div class="success-box">


    <div class="success-icon">
        🎉
    </div>


    <h1>
        Order Placed Successfully!
    </h1>


    <p class="message">

        Thank you,

        <strong>
            <?php
            echo htmlspecialchars(
                $customer_name
            );
            ?>
        </strong>

        !

        <br>

        Your skincare order has been
        received successfully.

    </p>


    <div class="order-details">


        <!-- ORDER ID -->

        <p>

            <strong>
                Order ID:
            </strong>

            #

            <?php
            echo $order_id;
            ?>

        </p>


        <!-- PAYMENT -->

        <p>

            <strong>
                Payment Method:
            </strong>

            <?php
            echo htmlspecialchars(
                $payment_method
            );
            ?>

        </p>


        <!-- PRODUCTS -->

        <div class="product-list">

            <strong>
                Ordered Products:
            </strong>


            <?php

            foreach ($cart_items as $item) {

                $itemName =
                    isset($item["product_name"])
                    ? $item["product_name"]
                    : "";

                $itemPrice =
                    isset($item["price"])
                    ? floatval($item["price"])
                    : 0;

                $itemQuantity =
                    isset($item["quantity"])
                    ? intval($item["quantity"])
                    : 1;

                $itemSubtotal =
                    $itemPrice * $itemQuantity;


                if (
                    $itemName == "" ||
                    $itemQuantity <= 0
                ) {
                    continue;
                }

                ?>

                <div class="product-row">


                    <div class="product-name">

                        <?php

                        echo htmlspecialchars(
                            $itemName
                        );

                        ?>

                    </div>


                    <div class="product-qty">

                        ×
                        <?php
                        echo $itemQuantity;
                        ?>

                    </div>


                    <div class="product-price">

                        ₹
                        <?php

                        echo number_format(
                            $itemSubtotal,
                            2
                        );

                        ?>

                    </div>


                </div>

                <?php

            }

            ?>


            <!-- TOTAL -->

            <div class="total-row">

                Total Amount:

                ₹

                <?php

                echo number_format(
                    $total_amount,
                    2
                );

                ?>

            </div>


        </div>


        <!-- ADDRESS -->

        <p>

            <strong>
                Delivery Address:
            </strong>

            <br>

            <?php

            echo nl2br(
                htmlspecialchars($address)
            );

            ?>

        </p>


    </div>


    <!-- ==================================
         BUTTONS
         ================================== -->

    <div class="button-container">


        <a
            class="back-btn"
            href="index.php"
        >

            Continue Shopping 🛍️

        </a>


        <a
            class="feedback-btn"
            href="index.php?feedback=1"
        >

            Give Feedback 💌

        </a>


    </div>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>