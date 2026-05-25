"use-strict";

console.log("Hi :)");


const nav = document.querySelector(".navList");
const showMenuBtn = document.querySelector(".showMenu");
const closeBtn = document.querySelector(".close");
const overlay = document.querySelector(".overlay");

try {
    showMenuBtn.addEventListener("click", showMenu);
    closeBtn.addEventListener("click", showMenu);
    overlay.addEventListener("click", overlayHide);

} catch (e) {
    // console.log(e);
}



if (document.querySelector('.sidebar')) {
    try {
        document.querySelector('.hamburger').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('active');
        });

        document.querySelector('.closeBtn').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('active');
        });

        overlay.addEventListener("click", overlayHide);
    } catch (e) {
        // console.log(e);
    }
}




if (document.querySelector("#map")) {
    // console.log("bruh");
    try {

        const zoom = 17;
        const active = document.querySelector(".activeBtn");
        let coords = active.dataset.coords.split(",");
        let lat = coords[0];
        let long = coords[1];

        document.querySelector(".cityLabel").textContent = active.dataset.city;
        document.querySelector(".fullAddress").innerHTML = active.dataset.fulladdress;

        const map = L.map('map').setView([lat, long], zoom)

        L.maplibreGL({
            style: 'https://tiles.openfreemap.org/styles/bright',
        }).addTo(map)

        document.querySelectorAll(".locBtn").forEach((btn) => {
            coords = btn.dataset.coords.split(",");
            lat = coords[0];
            long = coords[1];
            L.marker([lat, long]).addTo(map);
        });

        map.attributionControl.addAttribution("OpenFreeMap © OpenMapTiles Data from OpenStreetMap");

        document.querySelectorAll(".locBtn").forEach((e) => {
            e.addEventListener("click", (ev) => {
                coords = ev.currentTarget.dataset.coords.split(",");
                fullAdd = ev.currentTarget.dataset.fulladdress;
                cityLabel = ev.currentTarget.dataset.city;
                lat = coords[0];
                long = coords[1];

                console.log(ev.currentTarget.dataset);


                map.setView([lat, long], zoom);

                document.querySelectorAll(".locBtn").forEach((btn) => btn.classList.remove("activeBtn"));

                ev.currentTarget.classList.add("activeBtn");

                document.querySelector(".cityLabel").textContent = cityLabel;
                document.querySelector(".fullAddress").textContent = fullAdd;
            });
        });
    } catch (e) {
        console.log(e);
    }

}


function showMenu(e) {
    // console.log("brubfiwfiwrbfiw");
    nav.classList.toggle("show");
}

function overlayHide(e) {

    overlay.classList.toggle("hide");
}