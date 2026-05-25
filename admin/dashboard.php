<?php

require_once('../includes/auth.php');
require_admin_login();

require_once("../includes/db.php");


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulakenyo's - Dashboard</title>
    <link rel="stylesheet" href="../css/styles.css">
    <script src="../js/scripts.js" defer></script>
</head>

<body>
    <div class="overlay hidden"></div>

    <div class="burgerCont">
        <div class="hamburger"><img src="../res/icons/bars-solid.svg" height="28px" width="28px" alt="" srcset=""></div>
    </div>

    <div class="sidebar">
        <button class="closeBtn iconBtn dbClose">
            <svg class="svgIcon" xmlns=" http://www.w3.org/2000/svg"
                viewBox="0 0 384 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                <path fill="currentColor" height="24px"
                    d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
            </svg>
        </button>

        <h2>Admin Panel</h2>
        <ul>
            <li><a href="./dashboard.php">Dashboard</a></li>
            <li><a href="./dashboard-menu.php">Menu</a></li>
            <li><a href="./dashboard-reviews.php">Reviews</a></li>
            <li><a href="./logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main">
        <h1>Dashboard</h1>

        <form class="nostyle">

            <table id="pending">
                <h3 class="br">Pending Reviews</h3>
                <tbody>
                    <tr>
                        <th><input type='checkbox' name='selected[]' id="selectAll" data-table='1'></th>
                        <th>Name</th>
                        <th>Review</th>
                        <th>Email</th>
                        <th>Image File</th>
                        <th>Date Submitted</th>
                    </tr>


                    <?php

                    $sql = "SELECT * FROM reviewsPending";

                    $result = $con->query($sql);

                    if (!$result) {
                        die("Invalid Query: " . $con->connect_error);
                    }

                    while ($row = $result->fetch_assoc()) {

                        echo "
                        <tr data-id='$row[id]'>
                            <td class-'select'><input type='checkbox' class='checkbox' name='selected[]' value='pending:$row[id]' data-table='1'></td>
                            <td class='tdName'>$row[username]</td>
                            <td class='tdFoodDesc'>$row[message]</td>
                            <td class='tdemail'>$row[email]</td>
                            <td class='tdImgPath'>$row[imgFile]</td>
                            <td class='tdDate'>$row[reviewSubmitted]</td>
                        </tr>
                        ";

                    }

                    ?>

                </tbody>
            </table>

        </form>

    </div>


</html>