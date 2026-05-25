<?php
require_once("./includes/db.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">
    <title>Bulakenyo's</title>
    <script src="./js/scripts.js" defer></script>
</head>

<body>


    <div class="overlay hidden"></div>
    <div class="navBar">
        <nav>

            <img id="bulakenyosLogo" src="./res/logos/bulakenyosLogo.png">

            <a class="showMenu iconBtn">
                <img src="./res/icons/bars-solid.svg" alt="Menu a" height="28px" width="28px">
            </a>

            <ul class="navList">

                <a class="close iconBtn">
                    <img src="./res/icons/xmark-solid.svg" alt="Close a" height="28px" width="28px">
                </a>

                <li><a href="./index.php">Home</a></li>
                <li><a href="./about.php">About</a></li>
                <li><a href="./menu.php">Menu</a></li>
                <li><a href="./locations.php">Locations</a></li>
                <li><a href="./contacts.php">Contacts</a></li>
            </ul>
        </nav>
    </div>

    <div class="hero">
        <div class="heroWrapper">
            <h1>We serve affordable,<br> yet delicous food</h1>
            <a href="./locations.php">Visit Us</a>
        </div>

    </div>

    <main>

        <section class="welcomeSection">
            <h1>Welcome to Bulakenyo's</h1>
            <p>We're glad you're here—enjoy good food and comforting flavors, served with care.</p>

            <div class="iframeContainer">
                <iframe src="" frameborder="0" class="responsive-iframe"></iframe>
            </div>

        </section>

        <section class="menuSection left">
            <h1>See our Menu</h1>
            <div class="imgWrapper">
                <img src="./res/images/placeholder.png" alt="">
            </div>
            <p>Welcome to Bulakenyo’s, where we serve up authentic Filipino short-order meals made with fresh
                ingredients and rich, traditional flavors. From sizzling silog meals to hearty comfort food, our menu is
                packed with delicious options perfect for any craving. </p>

            <a>See Menu</a>

        </section>


        <div class="deliveryWrapper">

            <section class="deliverySection right">
                <h1>We offer food delivery and pick-up</h1>
                <div class="imgWrapper">
                    <img src="./res/images/grab.png" alt="Grab Driver pickup food">
                </div>

                <p>We are on <a class="inline" href="">GrabFood</a>
                    and <a class="inline" href="">Foodpanda</a>. We also
                    offer advanced orders for pick-up. Just contact us via our
                    phone number beforehand!</p>

                <a id="orderNowBtn" href="./contacts.php">Order Now</a>
            </section>
        </div>

        <section class="reviewSection">
            <h1>Hear more from our customers</h1>
            <p>See what our customers think of us. You can share your own experience as well here</p>
            <div class="cardContainer">

                <?php

                $sql = "SELECT * FROM reviewsApproved LIMIT 3";

                $result = $con->query($sql);

                if (!$result) {
                    die("Invalid Query: " . $con->connect_error);
                }

                while ($row = $result->fetch_assoc()) {
                    $filename = 'Default_pfp.jpg';
                    if (!empty($row['imgFile'])) {
                        $filename = $row['imgFile'];
                    }

                    echo "<div class='card'>
                    <img src='./res/images/pfp/$filename' alt=''>
                    <h3>$row[username]</h3>
                    <p>$row[message]</p>
                    </div>";
                }

                ?>
            </div>

            <a href="./testimonials.php" class="seeMoreBtn">See More</a>
        </section>

        <section class="packageSection right">
            <h1>Our Story</h1>
            <div class="imgWrapper">
                <img src="./res/images/front.png" alt="">
            </div>

            <p>
                We here at Bulakenyo's, we’re all about bringing the comfort and flavor of Filipino home cooking to your
                table. Our goal is simple: to serve hearty, satisfying meals that don’t break the bank. Whether you’re
                craving a classic favorite or something new, we’re here to share the rich taste one
                plate at a time.
            </p>

            <a href="./about.php">Learn More</a>

        </section>

    </main>

    <footer>

        <div class="footerWrapper">

            <ul>
                <li><a href="./index.php">Home</a></li>
                <li><a href="./about.php">About</a></li>
                <li><a href="./menu.php">Menu</a></li>
                <li><a href="./locations.php">Locations</a></li>
                <li><a href="./contacts.php">Contacts</a></li>
                <li><a href="./testimonials.php">Reviews</a></li>
            </ul>

            <small class="copyright">
                © 2025 Bulakenyo’s, All Rights Reserved
            </small>

            <ul class="otherLinks">
                <li><a
                        href="https://grab.onelink.me/2695613898?pid=inappsharing&c=2-C4CWRTVZJYUGLJ&is_retargeting=true&af_dp=grab%3A%2F%2Fopen%3FscreenType%3DGRABFOOD%26sourceID%3DA4pcqCZkS4%26merchantIDs%3D2-C4CWRTVZJYUGLJ&af_force_deeplink=true&af_web_dp=https%3A%2F%2Fwww.grab.com%2Fdownload">GrabFood</a>
                </li>
                <li><a href="https://foodpanda.page.link/SFaPFZ1ix1Keu2o97">Foodpanda</a></li>
            </ul>
        </div>

    </footer>


</body>

</html>