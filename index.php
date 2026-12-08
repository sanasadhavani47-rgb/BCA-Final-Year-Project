<?php

session_start();

include "db.php";

// Check login session
$isLoggedIn = isset($_SESSION["user_id"]);

$loggedInName = $isLoggedIn
    ? $_SESSION["full_name"]
    : "";


// =========================================
// GET PRODUCTS FROM MYSQL
// =========================================

$products = [];

$productResult = mysqli_query(
    $conn,
    "SELECT * FROM products ORDER BY id DESC"
);

if ($productResult) {

    while ($row = mysqli_fetch_assoc($productResult)) {

        $products[] = $row;

    }

}


// =========================================
// GET SKINCARE TIPS FROM MYSQL
// =========================================

$tips = [];

$tipResult = mysqli_query(
    $conn,
    "SELECT * FROM tips ORDER BY id DESC"
);

if ($tipResult) {

    while ($row = mysqli_fetch_assoc($tipResult)) {

        $tips[] = $row;

    }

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
    S.S Skincare | Pure, Effective & Vegan Skincare
</title>

<link
    rel="stylesheet"
    href="css/style.css"
>

<style>

    /* =====================================
       S.S SKINCARE HEADER LOGO
    ====================================== */

    .logo {
        display: flex;
        align-items: center;
        text-decoration: none;
        cursor: pointer;
    }

    .ss-logo-image {
        width: 230px;
        height: auto;
        display: block;
        object-fit: contain;
    }

    @media (max-width: 900px) {

        .ss-logo-image {
            width: 190px;
        }

    }


    /* =====================================
       PAYMENT METHOD DETAILS
    ====================================== */

    .payment-details {
        margin-top: 14px;
        padding: 16px;
        border: 1px solid rgba(94, 35, 157, 0.18);
        border-radius: 14px;
        background: rgba(249, 242, 252, 0.75);
    }

    .payment-details h4 {
        margin: 0 0 10px;
        color: var(--ss-purple);
        text-align: center;
        font-size: 16px;
    }

    .upi-payment-box {
        text-align: center;
    }

    .upi-payment-box p {
        margin: 6px 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    #upiQrCode {
        width: 190px;
        min-height: 190px;
        margin: 12px auto;
        padding: 10px;
        background: #fff;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
    }

    #upiQrCode img,
    #upiQrCode canvas {
        max-width: 170px;
        max-height: 170px;
        display: block;
    }

    .upi-id {
        display: inline-block;
        margin-top: 4px;
        padding: 7px 12px;
        border-radius: 20px;
        background: #fff;
        color: var(--ss-purple);
        font-weight: 700;
        font-size: 13px;
    }

    .card-payment-box .card-row {
        display: flex;
        gap: 10px;
    }

    .card-payment-box .card-row .form-group {
        flex: 1;
    }

    .card-payment-box input {
        width: 100%;
        box-sizing: border-box;
    }

    .payment-note {
        margin-top: 8px;
        font-size: 12px;
        color: var(--text-muted);
        text-align: center;
        line-height: 1.5;
    }

    @media (max-width: 600px) {
        .card-payment-box .card-row {
            flex-direction: column;
            gap: 0;
        }

        #upiQrCode {
            width: 180px;
            min-height: 180px;
        }
    }

</style>

</head>

<body>

<!-- =========================================
     LOGIN SCREEN
========================================= -->

<div
    class="login-screen-overlay"
    id="entryLoginModal"
    style="<?php
        echo $isLoggedIn
            ? 'display:none;'
            : 'display:flex;';
    ?>"
>

<div class="login-box">


    <h2>
        Welcome to S.S Skincare
    </h2>


    <p>
        Please enter your details to explore
        products & offers
    </p>


    <form
        class="login-form"
        action="login.php"
        method="POST"
    >


        <!-- FULL NAME -->

        <div class="form-group">

            <label>
                Full Name *
            </label>


            <input
                type="text"
                id="loginName"
                name="full_name"
                placeholder="Enter your name"
                required
            >

        </div>



        <!-- EMAIL OR CONTACT NUMBER -->

        <div class="form-group">

            <label>
                Email or Contact Number *
            </label>


            <input
                type="text"
                id="loginContact"
                name="contact"
                placeholder="Enter email or 10-digit contact number"
                required
            >

        </div>



        <button
            type="submit"
            class="login-btn"
        >

            Continue to Shop ✨

        </button>


    </form>


</div>


</div>

<!-- =========================================
     MAIN WEBSITE
========================================= -->

<div
    id="mainSiteWrapper"
    style="<?php
        echo $isLoggedIn
            ? 'display:block;'
            : 'display:none;';
    ?>"
>

<!-- =====================================
     TOP OFFER BAR
====================================== -->

<div class="top-bar">

    ✨ SPECIAL OFFER:
    Get 10% OFF on Your First Pure Skincare Order!

    Use Code: SSGLOW ✨

</div>



<!-- =====================================
     HEADER
====================================== -->

<header>


    <!-- LOGO -->

    <a
        onclick="switchPage('home')"
        class="logo"
        aria-label="S.S Skincare"
    >

        <img
            src="images/ss-skincare-logo.png"
            alt="S.S Skincare"
            class="ss-logo-image"
        >

    </a>



    <!-- USER WELCOME -->

    <div
        class="welcome-badge"
        id="welcomeUserMsg"
    >

        <?php

        if ($isLoggedIn) {

            echo "🌸 Welcome, "
                . htmlspecialchars($loggedInName)
                . "!";

        } else {

            echo "Welcome!";

        }

        ?>

    </div>



    <!-- SEARCH -->

    <div class="search-box">

        <span class="search-icon">
            🔍
        </span>


        <input
            type="text"
            id="searchInput"
            oninput="searchProducts()"
            placeholder="Search product..."
        >

    </div>



    <!-- NAVIGATION -->

    <nav>


        <a
            onclick="switchPage('home')"
        >
            Home
        </a>


        <a
            onclick="switchPage('about')"
        >
            About Us
        </a>


        <a
            onclick="switchPage('feedback')"
        >
            Feedback
        </a>


        <a
            onclick="switchPage('contact')"
        >
            Contact Us
        </a>


    </nav>



    <!-- CART + LOGOUT -->

    <div
        style="
            display:flex;
            gap:10px;
            align-items:center;
        "
    >


        <button
            class="cart-btn"
            onclick="toggleCart()"
        >

            🛒 Bag

            <span
                class="cart-count"
                id="cartCount"
            >
                0
            </span>

        </button>



        <button
            class="logout-btn-header"
            onclick="window.location.href='logout.php'"
        >

            🚪 Logout

        </button>


    </div>


</header>



<!-- =====================================
     HOME PAGE
====================================== -->

<div
    id="homePage"
    class="page-section active-section"
    style="
        padding:0;
        background:none;
        box-shadow:none;
        max-width:100%;
    "
>


    <!-- HERO -->

    <section class="hero">


        <span class="hero-tag">

            PURE • DERMA-TESTED • 100% VEGAN

        </span>


        <h1>

            Personalized Glow For Everyone

        </h1>


        <p>

            Specially formulated clean, natural,
            and science-backed skincare products
            for your skin.

        </p>


    </section>



    <!-- PRODUCT CATALOG -->

    <section
        class="catalog"
        id="catalog"
    >


        <div class="section-header">


            <h2 class="section-title">

                Select Your Skin Type

            </h2>


        </div>



        <!-- SKIN TYPE BUTTONS -->

        <div class="skin-tabs">


            <button
                class="tab-btn active"
                onclick="filterSkin('all', this)"
            >

                All Products

            </button>


            <button
                class="tab-btn"
                onclick="filterSkin('oily', this)"
            >

                Oily Skin

            </button>


            <button
                class="tab-btn"
                onclick="filterSkin('dry', this)"
            >

                Dry Skin

            </button>


            <button
                class="tab-btn"
                onclick="filterSkin('sensitive', this)"
            >

                Sensitive Skin

            </button>


            <button
                class="tab-btn"
                onclick="filterSkin('normal', this)"
            >

                Normal Skin

            </button>


        </div>



        <!-- PRODUCT GRID -->

        <div
            class="product-grid"
            id="productGrid"
        >


            <?php if (count($products) > 0): ?>


                <?php foreach ($products as $product): ?>


                    <div
                        class="product-card"
                        data-skin-type="<?php
                            echo htmlspecialchars(
                                strtolower(
                                    $product['skin_type']
                                )
                            );
                        ?>"
                        data-product-name="<?php
                            echo htmlspecialchars(
                                strtolower(
                                    $product['name']
                                )
                            );
                        ?>"
                    >


                        <!-- PRODUCT IMAGE -->

                        <?php if (!empty($product['image'])): ?>

                            <img
                                src="<?php
                                    echo htmlspecialchars(
                                        $product['image']
                                    );
                                ?>"
                                alt="<?php
                                    echo htmlspecialchars(
                                        $product['name']
                                    );
                                ?>"
                                class="product-image"
                            >

                        <?php endif; ?>



                        <div class="product-info">


                            <!-- SKIN TYPE -->

                            <span
                                class="product-skin-type"
                            >

                                <?php
                                echo htmlspecialchars(
                                    $product['skin_type']
                                );
                                ?>

                                Skin

                            </span>



                            <!-- PRODUCT NAME -->

                            <h3>

                                <?php
                                echo htmlspecialchars(
                                    $product['name']
                                );
                                ?>

                            </h3>



                            <!-- DESCRIPTION -->

                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $product['description']
                                );
                                ?>

                            </p>



                            <!-- PRICE + CART -->

                            <div
                                class="product-bottom"
                            >


                                <strong>

                                    ₹<?php
                                    echo htmlspecialchars(
                                        $product['price']
                                    );
                                    ?>

                                </strong>



                                <button
                                    type="button"
                                    class="add-to-cart-btn"
                                    onclick="addToCart(<?php
                                        echo (int)$product['id'];
                                    ?>)"
                                >

                                    Add to Bag

                                </button>


                            </div>


                        </div>


                    </div>


                <?php endforeach; ?>


            <?php else: ?>


                <p
                    style="
                        text-align:center;
                        width:100%;
                    "
                >

                    No products available.

                </p>


            <?php endif; ?>


        </div>



        <!-- SKINCARE TIPS -->

        <div
            id="skinTipBanner"
            class="skin-tip-banner"
        >


            <h3 id="tipHeaderTitle">

                💡 Expert Skincare Recommendations

            </h3>



            <div
                class="tips-list"
                id="tipsContainerList"
            >


                <?php if (count($tips) > 0): ?>


                    <?php foreach ($tips as $tip): ?>


                        <div
                            class="tip-item"
                            data-skin-type="<?php
                                echo htmlspecialchars(
                                    strtolower(
                                        $tip['skin_type']
                                    )
                                );
                            ?>"
                        >


                            <h4>

                                <?php
                                echo htmlspecialchars(
                                    $tip['title']
                                );
                                ?>

                            </h4>



                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $tip['description']
                                );
                                ?>

                            </p>


                        </div>


                    <?php endforeach; ?>


                <?php else: ?>


                    <p>

                        No skincare tips available.

                    </p>


                <?php endif; ?>


            </div>


        </div>


    </section>


</div>



<!-- =====================================
     ABOUT US
====================================== -->

<div
    id="aboutPage"
    class="page-section"
>


    <div class="about-hero">


        <h2 class="section-title">

            About S.S Skincare

        </h2>


        <p class="section-subtitle">

            Redefining beauty through science,
            purity, and sustainability.

        </p>


    </div>



    <p
        style="
            text-align:center;
            color:var(--text-muted);
            max-width:800px;
            margin:0 auto 20px;
            font-size:15px;
        "
    >

        At <strong>S.S Skincare</strong>,
        we believe that healthy skin is the
        foundation of confidence.

        Born out of a passion for clean beauty,
        our formulations combine advanced
        dermatological science with the purest
        natural ingredients.

        Every product is carefully crafted to
        nourish, protect, and enhance your
        natural glow without compromise.

    </p>



    <div class="about-grid">


        <div class="about-card">


            <h3>

                🌿 100% Vegan & Cruelty-Free

            </h3>


            <p>

                Our ingredients are ethically sourced
                from nature and are never tested on animals.
                Pure care for your skin and the planet.

            </p>


        </div>



        <div class="about-card">


            <h3>

                🔬 Science-Backed Formulas

            </h3>


            <p>

                Developed with expert dermatologists
                using optimal concentrations of active
                ingredients for visible and safe results.

            </p>


        </div>



        <div class="about-card">


            <h3>

                ✨ Tailored For Every Skin

            </h3>


            <p>

                Whether your skin is oily, dry, or sensitive,
                we provide targeted solutions customized
                specifically for your unique skin type.

            </p>


        </div>


    </div>


</div>



<!-- =====================================
     FEEDBACK PAGE
====================================== -->

<div
    id="feedbackPage"
    class="page-section"
>


    <div class="section-header">


        <h2 class="section-title">

            💌 Share Your Feedback

        </h2>


        <p class="section-subtitle">

            Thank you for your order!
            Please let us know about your experience.

        </p>


    </div>



    <form
        class="form-container"
        action="feedback.php"
        method="POST"
    >


        <div class="form-group">


            <label for="feedRating">

                Rating *

            </label>


            <select
                id="feedRating"
                name="rating"
                required
            >


                <option value="5">

                    ⭐⭐⭐⭐⭐ (Excellent)

                </option>


                <option value="4">

                    ⭐⭐⭐⭐ (Good)

                </option>


                <option value="3">

                    ⭐⭐⭐ (Average)

                </option>


                <option value="2">

                    ⭐⭐ (Needs Improvement)

                </option>


                <option value="1">

                    ⭐ (Poor)

                </option>


            </select>


        </div>



        <div class="form-group">


            <label for="feedText">

                Your Feedback / Comments *

            </label>


            <textarea
                id="feedText"
                name="feedback_text"
                rows="5"
                placeholder="Tell us what you liked or how we can improve..."
                required
            ></textarea>


        </div>



        <button
            type="submit"
            class="submit-btn"
        >

            Submit Feedback 💌

        </button>


    </form>


</div>



<!-- =====================================
     CONTACT PAGE
====================================== -->

<div
    id="contactPage"
    class="page-section"
>


    <div class="section-header">


        <h2 class="section-title">

            Contact Us

        </h2>


        <p class="section-subtitle">

            Have questions?
            Get in touch with our support team.

        </p>


    </div>



    <div
        style="
            text-align:center;
            margin-bottom:20px;
            font-size:14px;
            color:var(--text-muted);
        "
    >

        📧 Email: support@ssskincare.com

        |

        📞 Helpline: +91 98765 43210

    </div>



    <form
        class="form-container"
        action="contact.php"
        method="POST"
    >


        <div class="form-group">


            <label>

                Your Subject *

            </label>


            <input
                type="text"
                id="conSubject"
                name="subject"
                placeholder="e.g. Order Status, Product Inquiry"
                required
            >


        </div>



        <div class="form-group">


            <label>

                Message *

            </label>


            <textarea
                id="conMessage"
                name="message"
                rows="4"
                placeholder="How can we help you?"
                required
            ></textarea>


        </div>



        <button
            type="submit"
            class="submit-btn"
        >

            Send Message 🚀

        </button>


    </form>


</div>



<!-- =====================================
     CART DRAWER
====================================== -->

<div
    class="modal-overlay"
    id="cartModal"
    onclick="closeCartOnOverlay(event)"
>


    <div class="cart-drawer">


        <div>


            <div class="cart-header">


                <h3>

                    Your Shopping Bag

                </h3>


                <button
                    class="close-btn"
                    onclick="toggleCart()"
                >

                    &times;

                </button>


            </div>



            <div
                class="cart-items"
                id="cartItems"
            ></div>


        </div>



        <!-- CHECKOUT -->

        <div class="checkout-box">


            <form id="deliveryForm">


                <div class="form-group">


                    <label>

                        Delivery Address *

                    </label>


                    <textarea
                        id="custAddress"
                        rows="2"
                        placeholder="Full address with pincode"
                        required
                    ></textarea>


                </div>



                <div class="form-group">

                    <label for="paymentMethod">

                        Payment Method *

                    </label>

                    <select
                        id="paymentMethod"
                        required
                        onchange="handlePaymentMethodChange()"
                    >

                        <option value="">

                            Select Payment Option

                        </option>

                        <option value="UPI">

                            UPI
                            (Google Pay / PhonePe / Paytm)

                        </option>

                        <option value="COD">

                            Cash on Delivery (COD)

                        </option>

                        <option value="Card">

                            Credit / Debit Card

                        </option>

                    </select>

                </div>

                <!-- UPI PAYMENT DETAILS -->
                <div
                    id="upiPaymentDetails"
                    class="payment-details upi-payment-box"
                    style="display:none;"
                >

                    <h4>📲 Scan & Pay with UPI</h4>

                    <p>
                        Scan this QR code using Google Pay, PhonePe,
                        Paytm or any UPI app.
                    </p>

                    <div id="upiQrCode"></div>

                    <div class="upi-id">
                        UPI ID: ssskincare@upi
                    </div>

                    <p class="payment-note">
                        After completing the payment, click
                        <strong>Place Order Now</strong>.
                    </p>

                </div>

                <!-- CARD PAYMENT DETAILS -->
                <div
                    id="cardPaymentDetails"
                    class="payment-details card-payment-box"
                    style="display:none;"
                >

                    <h4>💳 Card Payment Details</h4>

                    <div class="form-group">

                        <label for="cardNumber">
                            Card Number *
                        </label>

                        <input
                            type="text"
                            id="cardNumber"
                            inputmode="numeric"
                            maxlength="19"
                            placeholder="1234 5678 9012 3456"
                            autocomplete="off"
                        >

                    </div>

                    <div class="card-row">

                        <div class="form-group">

                            <label for="cardExpiry">
                                Expiry Date *
                            </label>

                            <input
                                type="text"
                                id="cardExpiry"
                                maxlength="5"
                                placeholder="MM/YY"
                                autocomplete="off"
                            >

                        </div>

                        <div class="form-group">

                            <label for="cardCvv">
                                CVV *
                            </label>

                            <input
                                type="password"
                                id="cardCvv"
                                inputmode="numeric"
                                maxlength="4"
                                placeholder="123"
                                autocomplete="off"
                            >

                        </div>

                    </div>

                    <div class="form-group">

                        <label for="cardName">
                            Card Holder Name *
                        </label>

                        <input
                            type="text"
                            id="cardName"
                            maxlength="80"
                            placeholder="Enter card holder name"
                            autocomplete="off"
                        >

                    </div>

                    <p class="payment-note">
                        🔒 Card details are used only for this demo
                        payment form and are not stored in the database.
                    </p>

                </div>


            </form>



            <div
                style="
                    font-weight:bold;
                    margin:10px 0;
                    color:var(--ss-purple);
                "
            >

                Total:

                <span id="grandTotal">

                    ₹0

                </span>

            </div>



            <button
                type="button"
                class="checkout-btn"
                onclick="submitOrder()"
            >

                Place Order Now

            </button>


        </div>


    </div>


</div>



<!-- =====================================
     TOAST
====================================== -->

<div
    class="toast"
    id="toast"
>

    Item added to bag!

</div>



<!-- =====================================
     FOOTER
====================================== -->

<footer>


    <p>

        &copy; 2026 S.S Skincare.
        Created for tailored beauty.

    </p>


</footer>
```

</div>

<!-- =========================================
     ORDER SUBMIT JAVASCRIPT
========================================= -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>

function handlePaymentMethodChange() {

    const paymentMethod =
        document.getElementById("paymentMethod").value;

    const upiBox =
        document.getElementById("upiPaymentDetails");

    const cardBox =
        document.getElementById("cardPaymentDetails");

    if (upiBox) {
        upiBox.style.display =
            paymentMethod === "UPI" ? "block" : "none";
    }

    if (cardBox) {
        cardBox.style.display =
            paymentMethod === "Card" ? "block" : "none";
    }

    if (paymentMethod === "UPI") {
        generateUpiQr();
    }

    if (paymentMethod !== "Card") {
        clearCardFields();
    }
}


function generateUpiQr() {

    const qrContainer =
        document.getElementById("upiQrCode");

    if (!qrContainer) {
        return;
    }

    const totalText =
        document.getElementById("grandTotal").innerText
            .replace("₹", "")
            .replace(/,/g, "")
            .trim();

    const amount = parseFloat(totalText) || 0;

    /*
       IMPORTANT:
       Replace this demo UPI ID with your real UPI ID
       before using the website for actual payment.
    */
    const upiId = "ssskincare@upi";

    const payeeName = "S.S Skincare";

    const upiUrl =
        "upi://pay?pa=" +
        encodeURIComponent(upiId) +
        "&pn=" +
        encodeURIComponent(payeeName) +
        "&am=" +
        encodeURIComponent(amount.toFixed(2)) +
        "&cu=INR";

    qrContainer.innerHTML = "";

    if (typeof QRCode === "undefined") {

        qrContainer.innerHTML =
            '<p style="color:#c43c7d;">' +
            'QR code library could not be loaded. ' +
            'Please check your internet connection.' +
            '</p>';

        return;
    }

    new QRCode(qrContainer, {
        text: upiUrl,
        width: 170,
        height: 170,
        correctLevel: QRCode.CorrectLevel.M
    });
}


function clearCardFields() {

    const cardNumber =
        document.getElementById("cardNumber");

    const cardExpiry =
        document.getElementById("cardExpiry");

    const cardCvv =
        document.getElementById("cardCvv");

    const cardName =
        document.getElementById("cardName");

    if (cardNumber) cardNumber.value = "";
    if (cardExpiry) cardExpiry.value = "";
    if (cardCvv) cardCvv.value = "";
    if (cardName) cardName.value = "";
}


/* Card number formatting */
document.addEventListener("DOMContentLoaded", function () {

    const cardNumber =
        document.getElementById("cardNumber");

    const cardExpiry =
        document.getElementById("cardExpiry");

    const cardCvv =
        document.getElementById("cardCvv");

    if (cardNumber) {

        cardNumber.addEventListener("input", function () {

            let value =
                this.value.replace(/\D/g, "").slice(0, 16);

            value =
                value.replace(/(.{4})/g, "$1 ").trim();

            this.value = value;

        });

    }

    if (cardExpiry) {

        cardExpiry.addEventListener("input", function () {

            let value =
                this.value.replace(/\D/g, "").slice(0, 4);

            if (value.length > 2) {
                value =
                    value.slice(0, 2) + "/" + value.slice(2);
            }

            this.value = value;

        });

    }

    if (cardCvv) {

        cardCvv.addEventListener("input", function () {

            this.value =
                this.value.replace(/\D/g, "").slice(0, 4);

        });

    }

});


function submitOrder() {


    <?php if (!$isLoggedIn): ?>


        alert(
            "Please login before placing an order."
        );

        window.location.href = "index.php";

        return;


    <?php endif; ?>


    // Delivery Address

    const addressElement =
        document.getElementById("custAddress");


    const address =
        addressElement.value.trim();



    // Payment Method

    const paymentElement =
        document.getElementById("paymentMethod");


    const paymentMethod =
        paymentElement.value;



    // Total

    const totalElement =
        document.getElementById("grandTotal");


    const total =
        totalElement.innerText
            .replace("₹", "")
            .replace(/,/g, "")
            .trim();



    // Validate Address

    if (address === "") {

        alert(
            "Please enter your delivery address."
        );

        addressElement.focus();

        return;

    }



    // Validate Payment

    if (paymentMethod === "") {

        alert(
            "Please select a payment method."
        );

        paymentElement.focus();

        return;

    }


    // =========================================
    // CARD VALIDATION
    // =========================================

    if (paymentMethod === "Card") {

        const cardNumber =
            document.getElementById("cardNumber").value
                .replace(/\s/g, "");

        const cardExpiry =
            document.getElementById("cardExpiry").value.trim();

        const cardCvv =
            document.getElementById("cardCvv").value.trim();

        const cardName =
            document.getElementById("cardName").value.trim();


        if (!/^\d{16}$/.test(cardNumber)) {

            alert(
                "Please enter a valid 16-digit card number."
            );

            document.getElementById("cardNumber").focus();

            return;

        }


        if (!/^(0[1-9]|1[0-2])\/\d{2}$/.test(cardExpiry)) {

            alert(
                "Please enter expiry date in MM/YY format."
            );

            document.getElementById("cardExpiry").focus();

            return;

        }


        if (!/^\d{3,4}$/.test(cardCvv)) {

            alert(
                "Please enter a valid CVV."
            );

            document.getElementById("cardCvv").focus();

            return;

        }


        if (cardName === "") {

            alert(
                "Please enter the card holder name."
            );

            document.getElementById("cardName").focus();

            return;

        }

    }



    // Convert Total

    const totalAmount =
        parseFloat(total);



    // Validate Total

    if (
        isNaN(totalAmount) ||
        totalAmount <= 0
    ) {

        alert(
            "Your cart is empty or order amount is invalid."
        );

        return;

    }



    // =========================================
    // CHECK CART
    // =========================================

    if (
        typeof cart === "undefined" ||
        !Array.isArray(cart) ||
        cart.length === 0
    ) {

        alert(
            "Your cart is empty."
        );

        return;

    }



    // =========================================
    // PREPARE CART ITEMS
    // =========================================

    const cartItems =
        cart.map(function(item) {

            return {

                product_id:
                    Number(item.id),

                product_name:
                    item.name,

                price:
                    Number(item.price),

                quantity:
                    Number(item.quantity),

                subtotal:
                    Number(item.price) *
                    Number(item.quantity)

            };

        });



    // =========================================
    // CREATE FORM
    // =========================================

    const form =
        document.createElement("form");


    form.method = "POST";


    form.action = "order.php";



    // Address

    const addressInput =
        document.createElement("input");


    addressInput.type = "hidden";


    addressInput.name = "address";


    addressInput.value = address;


    form.appendChild(addressInput);



    // Payment

    const paymentInput =
        document.createElement("input");


    paymentInput.type = "hidden";


    paymentInput.name = "payment_method";


    paymentInput.value = paymentMethod;


    form.appendChild(paymentInput);



    // Total

    const totalInput =
        document.createElement("input");


    totalInput.type = "hidden";


    totalInput.name = "total_amount";


    totalInput.value = totalAmount;


    form.appendChild(totalInput);



    // =========================================
    // CART ITEMS
    // =========================================

    const cartInput =
        document.createElement("input");


    cartInput.type = "hidden";


    cartInput.name = "cart_items";


    cartInput.value =
        JSON.stringify(cartItems);


    form.appendChild(cartInput);



    // Add form to document

    document.body.appendChild(form);



    // Submit order

    form.submit();

}

</script>

<!-- =========================================
     EXISTING JAVASCRIPT
========================================= -->

<script src="js/script.js"></script>

<!-- =========================================
     SEARCH BAR FIX
========================================= -->
<script>

function getActiveSkinType() {
    const activeButton = document.querySelector(".skin-tabs .tab-btn.active");

    if (!activeButton) {
        return "all";
    }

    const onclickText = activeButton.getAttribute("onclick") || "";
    const match = onclickText.match(/filterSkin\(['"]([^'"]+)['"]/i);

    return match ? match[1].toLowerCase() : "all";
}

function searchProducts() {
    const input = document.getElementById("searchInput");
    const productGrid = document.getElementById("productGrid");

    if (!input || !productGrid) {
        return;
    }

    const searchText = input.value.trim().toLowerCase();
    const activeSkin = getActiveSkinType();
    const cards = productGrid.querySelectorAll(".product-card");

    let visibleCount = 0;

    cards.forEach(function(card) {
        const productName = (card.getAttribute("data-product-name") || "").toLowerCase();
        const skinType = (card.getAttribute("data-skin-type") || "").toLowerCase();
        const productText = (card.textContent || "").toLowerCase();

        const matchesSearch =
            searchText === "" ||
            productName.includes(searchText) ||
            skinType.includes(searchText) ||
            productText.includes(searchText);

        const matchesSkin =
            activeSkin === "all" ||
            skinType === activeSkin ||
            skinType.includes(activeSkin);

        if (matchesSearch && matchesSkin) {
            card.style.display = "";
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    });

    let noResult = document.getElementById("searchNoResult");

    if (visibleCount === 0 && cards.length > 0) {
        if (!noResult) {
            noResult = document.createElement("p");
            noResult.id = "searchNoResult";
            noResult.style.textAlign = "center";
            noResult.style.width = "100%";
            noResult.style.gridColumn = "1 / -1";
            noResult.style.padding = "30px 10px";
            noResult.style.color = "var(--text-muted)";
            productGrid.appendChild(noResult);
        }

        noResult.textContent = searchText
            ? 'No products found for "' + input.value.trim() + '".'
            : "No products available for this skin type.";

        noResult.style.display = "block";
    } else if (noResult) {
        noResult.style.display = "none";
    }
}

// Re-apply search after changing the skin-type filter.
const originalFilterSkin = window.filterSkin;

window.filterSkin = function(skinType, button) {
    if (typeof originalFilterSkin === "function") {
        originalFilterSkin(skinType, button);
    }

    setTimeout(function() {
        searchProducts();
    }, 0);
};

</script>

<!-- =========================================
     FEEDBACK AUTO OPEN
========================================= -->

<script>

document.addEventListener(
    "DOMContentLoaded",
    function () {


        const urlParams =
            new URLSearchParams(
                window.location.search
            );


        if (
            urlParams.get("feedback") === "1"
        ) {


            // Hide all pages

            const pages =
                document.querySelectorAll(
                    ".page-section"
                );


            pages.forEach(
                function(page) {

                    page.style.display = "none";

                }
            );



            // Show feedback page

            const feedbackPage =
                document.getElementById(
                    "feedbackPage"
                );


            if (feedbackPage) {

                feedbackPage.style.display = "block";

            }



            // Remove feedback parameter

            if (
                window.history &&
                window.history.replaceState
            ) {

                window.history.replaceState(
                    {},
                    document.title,
                    "index.php"
                );

            }

        }

    }
);

</script>

</body>

</html>
