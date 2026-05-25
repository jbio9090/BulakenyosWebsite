<?php

session_start();

$errorMessage = "";

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (isset($_SESSION["formRes"])) {
    $errorMessage = $_SESSION["formRes"];
    unset($_SESSION["formRes"]);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">
    <title>Bulakenyo's - Reviews</title>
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

    <div class="banner">

        <div class="bannerWrapper">
            <h1 class="bannerHeader">Reviews</h1>
            <h4 class="bannerSubHeader">Share your experiences with us!</h4>
        </div>

    </div>

    <main>

        <form class="reviewForm" enctype="multipart/form-data" action="handler.php" method="POST">

            <h1>Review</h1>

            <?php if ($errorMessage) {
                
                echo "<p class='resMessage'>
                $errorMessage
                </p>";

            } ?>



            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <input type="text" name="full_name" class="required" autocomplete="off" aria-hidden="true">

            <div class="previewImg">
                <div class="imgContainer">
                    <p class="pfpLabel">Your Profile Picture</p>
                    <img id="profilePic" src="">
                </div>

                <input type="file" name="imgInput" class="imgInput"  accept=".png, .jpg, .jpeg, .webp, image/png, image/jpg, image/png">
            </div>


            <input type="text" class="nameInput" name="username" placeholder="Your Name" required>
            <input type="email" class="emailInput" name="email" placeholder="Your Email" required>
            <textarea type="text" class="messageInput" name="message" placeholder="Your Message" maxlength="300" required></textarea>

            <button type="submit">Submit</button>
        </form>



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
                <li><a href="https://grab.onelink.me/2695613898?pid=inappsharing&c=2-C4CWRTVZJYUGLJ&is_retargeting=true&af_dp=grab%3A%2F%2Fopen%3FscreenType%3DGRABFOOD%26sourceID%3DA4pcqCZkS4%26merchantIDs%3D2-C4CWRTVZJYUGLJ&af_force_deeplink=true&af_web_dp=https%3A%2F%2Fwww.grab.com%2Fdownload">GrabFood</a></li>
                <li><a href="https://foodpanda.page.link/SFaPFZ1ix1Keu2o97">Foodpanda</a></li>

                
            </ul>
        </div>

    </footer>

    <script>
        "use-strict";

        document.querySelector(".imgInput").addEventListener("change", (e) => {
            if (e.target.files[0] > 2097152) {
                alert("File size cannot exceed 2MB");
                e.target.value = "";
            }

            const pfp = document.getElementById("profilePic");
            pfp.src = URL.createObjectURL(e.target.files[0]);
            pfp.onload = function () {
                URL.revokeObjectURL(pfp.src);
            }
        });
    </script>

</body>

</html>