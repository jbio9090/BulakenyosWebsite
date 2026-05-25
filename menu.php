<?php

require_once('./includes/db.php');

?>

<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <link rel='stylesheet' href='./css/styles.css'>
    <title>Bulakenyo's - Menu</title>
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
            <h1 class='bannerHeader'>Menu</h1>
            <h4 class='bannerSubHeader'>Filipino short-order meals made with fresh ingredients
                and rich, traditional flavors.</h4>
        </div>

    </div>

    <main>

        <div class='container'>


            <?php
            $result = $con->query("Select DISTINCT foodType from menu Where foodType != ''");

            if (!$result) {
                die("error: " . $con->error);
            }

            $allFoodTypes = array();

            while ($row = $result->fetch_assoc()) {
                $allFoodTypes[] = $row['foodType'];
            }



            foreach ($allFoodTypes as $type) {
                // echo $type;
            
                $result = $con->query("SELECT * FROM menu WHERE foodType = '$type'");

                if (!$result) {
                    die("error: " . $con->error);
                }

                $formal = ucfirst(strtolower($type));

                if ($result->num_rows > 0) {


                    echo "<div class='foodSection'>
                    <div class='foodTypeHeader'>
                        <div class='headerContainer'>
                            <h3 class='headerFoodName'>
                                $formal
                            </h3>
                            <button class='expandBtn'>
                                <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 448 512'>
                                    <path fill='currentColor' height='22px'
                                        d='M201.4 374.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 306.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z' />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class='foodCardContainer'>";

                    while ($row = $result->fetch_assoc()) {

                        $filenameMenu = 'Default_menu.png';

                        if (!empty($row['imgFile'])) {
                            $filenameMenu = $row['imgFile'];
                        }


                        echo ("<div class='foodCard'>
                            <img src='./res/images/menu/$filenameMenu' alt='$row[foodName]'>
                            <div class='foodInfoContainer'>
                                <h3 class='foodName'>$row[foodName]</h3>
                                <h4 class='price'>$row[price]</h4>
                                <div class='foodDesc'>$row[foodDesc]</div>
                            </div>
                        </div>");
                    }

                    echo "</div>
                </div>";
                }

                // echo"$result->num_rows";
            


            }

            ?>

    </main>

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

    <script>
        'use-strict';
        const expand = document.querySelectorAll('.expandBtn');

        expand.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.currentTarget.classList.toggle('rotate');
                e.currentTarget.parentNode.parentNode.parentNode.childNodes[3].classList.toggle('expand');
            });
        })


    </script>

</body>

</html>