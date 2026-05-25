<?php

require_once("./includes/db.php");

?>


<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <link rel='stylesheet' href='./css/styles.css'>
    <title>Bulakenyo's - Testimonials</title>
    <script src='./js/scripts.js' defer></script>
</head>

<body>

    <div class='overlay hidden'></div>

    <div class='navBar'>
        <nav>
            <img id='bulakenyosLogo' src='./res/logos/bulakenyosLogo.png'>

            <a class='showMenu iconBtn'>
                <img src='./res/icons/bars-solid.svg' alt='Menu a' height='28px' width='28px'>
            </a>

            <ul class='navList'>
                <a class='close iconBtn'>
                    <img src='./res/icons/xmark-solid.svg' alt='Close a' height='28px' width='28px'>
                </a>

                <li><a href='./index.php'>Home</a></li>
                <li><a href='./about.php'>About</a></li>
                <li><a href='./menu.php'>Menu</a></li>
                <li><a href='./locations.php'>Locations</a></li>
                <li><a href='./contacts.php'>Contacts</a></li>
            </ul>
        </nav>
    </div>

    <div class='banner'>

        <div class='bannerWrapper'>
            <h1 class='bannerHeader'>Reviews</h1>
            <h4 class='bannerSubHeader'>Share your experiences with us!</h4>
        </div>

    </div>

    <main>

    </main>


    <section class='testIntro'>
        <p>
            Hear directly from our customers. If you want to leave us a review yourself click this button.
        </p>
        <a href='./reviews.php' class='leaveReview'>Leave a Review</a>
    </section>


    <div class='reviewSection marginBottom'>
        <div class='cardContainer'>

            <?php

            $sql = "SELECT * FROM reviewsApproved";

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
    </div>

    <footer>

        <div class='footerWrapper'>

            <ul>
                <li><a href='./index.php'>Home</a></li>
                <li><a href='./about.php'>About</a></li>
                <li><a href='./menu.php'>Menu</a></li>
                <li><a href='./locations.php'>Locations</a></li>
                <li><a href='./contacts.php'>Contacts</a></li>
                <li><a href='./testimonials.php'>Reviews</a></li>
            </ul>

            <small class='copyright'>
                © 2025 Bulakenyo’s, All Rights Reserved
            </small>

            <ul class='otherLinks'>
                <li><a href='https://grab.onelink.me/2695613898?pid=inappsharing&c=2-C4CWRTVZJYUGLJ&is_retargeting=true&af_dp=grab%3A%2F%2Fopen%3FscreenType%3DGRABFOOD%26sourceID%3DA4pcqCZkS4%26merchantIDs%3D2-C4CWRTVZJYUGLJ&af_force_deeplink=true&af_web_dp=https%3A%2F%2Fwww.grab.com%2Fdownload'>GrabFood</a></li>
                <li><a href='https://foodpanda.page.link/SFaPFZ1ix1Keu2o97'>Foodpanda</a></li>
                <li><a href=''>Facebook</a></li>
            </ul>
        </div>

    </footer>


</body>

</html>