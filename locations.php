<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">
    <title>Bulakenyo's - Locations</title>
    <script src="./js/scripts.js" defer></script>
    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <!-- Maplibre GL -->
    <link href="https://unpkg.com/maplibre-gl/dist/maplibre-gl.css" rel="stylesheet" />
    <script src="https://unpkg.com/maplibre-gl/dist/maplibre-gl.js"></script>

    <!-- Maplibre GL Leaflet  -->
    <script src="https://unpkg.com/@maplibre/maplibre-gl-leaflet/leaflet-maplibre-gl.js"></script>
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
            <h1 class="bannerHeader">Locations</h1>
            <h4 class="bannerSubHeader">Come and visit us</h4>
        </div>

    </div>

    <main>

        <div class="splitContainer">
            <div class="locationBtns">
                <button class="locBtn" data-coords="14.751748042945568,121.01826940881587" data-city="Caloocan"
                    data-fullAddress="Lot 1108 C Barrio Road, Caloocan, 1421 Metro Manila">Caloocan</button>
                <button class="locBtn activeBtn" data-coords="14.740688476011186,120.99024972616576"
                    data-city="Valenzuela"
                    data-fullAddress="115 Faustino St. Punturin , Valenzuela, Philippines">Valenzuela</button>
            </div>

            <div class="locationInfo">
                <h1 class="cityLabel"></h1>
                <p class="fullAddress" style="display: block"></p>

                <h3><?php echo "Opening Hours" ?></h3>
                <p><?php echo "10:45am-8:45pm" ?></p>

                <div class="mapContainer">
                    <div id="map">
                    </div>
                </div>
            </div>




        </div>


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


</body>

</html>