<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">
    <title>Bulakenyo's - Contact Us</title>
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
            <h1 class="bannerHeader">Contacts</h1>
            <h4 class="bannerSubHeader">Come and visit us</h4>
        </div>

    </div>

    <main>

        <div class="splitContainer">
            <div class="locationBtns">
                <button class="locBtn" data-phone="0964 167 4221" data-email="bulakenyos01@gmail.com" data-grab=""
                    data-foodpanda="" data-fb="https://www.facebook.com/bulakenyosbagumbong">Caloocan</button>

                <button class="locBtn activeBtn" data-phone="0936 081 1233" data-email="bulakenyos0128@gmail.com"
                    data-grab="" data-foodpanda="" data-fb="https://www.facebook.com/bulakenyos0128">Valenzuela</button>
            </div>

            <div class="contactInfo">
                <div class="address">
                    <h1 id="city"></h1>
                </div>

                <div class="phoneNum">
                    <h2>Contact No.</h2>
                    <p id="phone"></p>
                </div>

                <div class="emailContainer">
                    <h2>Email</h2>
                    <p id="email"></p>
                </div>

                <div class="socialMedia">
                    <h2>Social Media</h2>
                    <div class="buttonWrapper">
                        <a href="" id="fb">
                            Facebook
                        </a>
                    </div>
                </div>

                <div class="deliveryContainer">
                    <h2>Delivery</h2>
                    <div class="buttonWrapper">
                        <a href="https://foodpanda.page.link/SFaPFZ1ix1Keu2o97" id="foodpanda"
                            class="otherLogo">FoodPanda</a>
                        <a href="https://grab.onelink.me/2695613898?pid=inappsharing&c=2-C4CWRTVZJYUGLJ&is_retargeting=true&af_dp=grab%3A%2F%2Fopen%3FscreenType%3DGRABFOOD%26sourceID%3DA4pcqCZkS4%26merchantIDs%3D2-C4CWRTVZJYUGLJ&af_force_deeplink=true&af_web_dp=https%3A%2F%2Fwww.grab.com%2Fdownload"
                            id="grabfood" class="otherLogo">GrabFood</a>
                    </div>

                </div>
            </div>

            <form class="contactForm" action="" method="POST" enctype="text/plain">

                <h1>Get in touch</h1>
                <p>
                    Have a question or request? Send us a message!
                </p>

                <input type="text" class="nameInput" name="username" placeholder="Your Name">
                <input type="text" class="emailInput" name="email" placeholder="Your Email">
                <textarea type="text" class="messageInput" name="message" placeholder="Your Message"></textarea>

                <button class="submitBtn" type="submit">Contact Us</button>

            </form>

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
                <li><a
                        href="https://grab.onelink.me/2695613898?pid=inappsharing&c=2-C4CWRTVZJYUGLJ&is_retargeting=true&af_dp=grab%3A%2F%2Fopen%3FscreenType%3DGRABFOOD%26sourceID%3DA4pcqCZkS4%26merchantIDs%3D2-C4CWRTVZJYUGLJ&af_force_deeplink=true&af_web_dp=https%3A%2F%2Fwww.grab.com%2Fdownload">GrabFood</a>
                </li>
                <li><a href="https://foodpanda.page.link/SFaPFZ1ix1Keu2o97">Foodpanda</a></li>
            </ul>
        </div>

    </footer>


    <script>
        "use-strict";

        const active = document.querySelector(".activeBtn");
        const contactForm = document.querySelector(".contactForm");

        document.querySelector("#email").textContent = active.dataset.email;
        document.querySelector("#phone").innerHTML = active.dataset.phone;
        document.querySelector("#city").innerHTML = active.textContent;
        document.querySelector("#fb").href = active.dataset.fb;

        contactForm.action = `mailto:${active.dataset.email}`;

        document.querySelectorAll(".locBtn").forEach((btn) => {
            btn.addEventListener("click", (ev) => {
                let email = ev.currentTarget.dataset.email;
                let phone = ev.currentTarget.dataset.phone;
                let city = ev.currentTarget.textContent;
                let fb = ev.currentTarget.dataset.fb;

                const contactForm = document.querySelector(".contactForm");

                contactForm.action = `mailto:${email}`;

                document.querySelector("#email").textContent = email;
                document.querySelector("#phone").innerHTML = phone;
                document.querySelector("#city").innerHTML = city;
                document.querySelector("#fb").href = fb;

                document.querySelectorAll(".locBtn").forEach((btn) => btn.classList.remove("activeBtn"));

                ev.currentTarget.classList.add("activeBtn");
            })
        });



    </script>
</body>

</html>