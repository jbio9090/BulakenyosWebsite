<?php
require_once('../includes/auth.php');
require_admin_login();
require_once("../includes/db.php");

$resultMessage = "";



if (isset($_POST["action"])) {

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid CSRF token");
    }

    $action = $_POST["action"];
    $destination = "./../res/images/menu/";

    if (strpos($action, "delete") === 0) {
        $foodId = str_replace('delete:', '', $action);

        if (!is_numeric($foodId)) {
            $resultMessage = "Invalid food ID.";
        } else {

            $getImg = $con->prepare("SELECT imgFile FROM menu WHERE foodId = ?");
            if (!$getImg) {
                $resultMessage = "Prepare failed: " . $con->error;
            } else {
                $getImg->bind_param("i", $foodId);
                $getImg->execute();
                $result = $getImg->get_result();
                while ($row = $result->fetch_assoc()) {
                    if (file_exists($destination . $row['imgFile'])) {
                        unlink($destination . $row['imgFile']);
                        $resultMessage = "Deleted $row[imgFile]";
                    }
                }
                $getImg->close();
            }

            $stmt = $con->prepare("DELETE FROM menu WHERE foodId = ?");
            if (!$stmt) {
                $resultMessage = "Prepare failed: " . $con->error;
            } else {
                $stmt->bind_param("i", $foodId);
                $stmt->execute();

                if ($stmt->affected_rows > 0) {
                    $resultMessage = "One Item deleted successfully.";
                } else {
                    $resultMessage = "No food item found with ID: $foodId";
                }

                $stmt->close();

            }
        }
    } else if ($action === "bulk") {


        if (!empty($_POST['selected'])) {

            $selectedIds = array_filter($_POST['selected'], 'is_numeric');
            $idList = implode(', ', $selectedIds);
            $numOfItems = count($selectedIds);



            do {

                if ($numOfItems == 0) {
                    $resultMessage = "No items selected for bulk delete.";
                    break;
                }

                $placeholders = implode(',', array_fill(0, $numOfItems, '?'));
                $sql = "DELETE FROM menu WHERE foodId IN ($placeholders)";


                $stmt = $con->prepare($sql);

                if (!$stmt) {
                    die("Prepare failed: " . $con->error);
                }

                $types = str_repeat("i", $numOfItems);
                $resultMessage = "Bulk selected IDs: " . $idList . " (" . $numOfItems . " items) (types: " . $types . " )";

                $getImg = $con->prepare("SELECT imgFile FROM menu WHERE foodId IN ($placeholders)");

                if (!$getImg) {
                    die("Prepare failed: " . $con->error);
                } else {
                    $ids = null;

                    // echo $types . ", " . $numOfItems;
                    $getImg->bind_param($types, ...$selectedIds);
                    $getImg->execute();
                    $result = $getImg->get_result();
                    while ($row = $result->fetch_assoc()) {
                        if (file_exists($destination . $row['imgFile'])) {
                            unlink($destination . $row['imgFile']);
                        }
                    }
                    $getImg->close();
                }

                $stmt->bind_param($types, ...$selectedIds);
                $stmt->execute();
                $resultMessage = "Deleted " . $stmt->affected_rows . " items.";

                $stmt->close();
            } while (false);


        } else {
            $resultMessage = "No items selected for bulk delete.";
        }

    } else {
        $resultMessage = "Unknown action.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Menu</title>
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

        <form class="nostyle" method="POST">

            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <?php echo "<p>$resultMessage</p>"; ?>

            <div class="header">
                <h2>Menu</h2>

                <a class="linkBtn" id="addItem" href="./dashboard-create.php">
                    <svg xmlns="http://www.w3.org/2000/svg" height="18px"
                        viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path fill="currentColor"
                            d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z" />
                    </svg>
                    Add
                </a>

                <button type="submit" class="bulkDel linkBtn" name="action" value="bulk">
                    <svg xmlns="http://www.w3.org/2000/svg" height="18px"
                        viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path fill="currentColor"
                            d="M135.2 17.7L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-7.2-14.3C307.4 6.8 296.3 0 284.2 0L163.8 0c-12.1 0-23.2 6.8-28.6 17.7zM416 128L32 128 53.2 467c1.6 25.3 22.6 45 47.9 45l245.8 0c25.3 0 46.3-19.7 47.9-45L416 128z" />
                    </svg>
                    Delete
                </button>

            </div>

            <table>
                <tbody>

                    <tr>
                        <th><input type='checkbox' name='selected[]' id="selectAll"></th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Image File</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>


                    <?php

                    $sql = "SELECT * FROM menu";

                    $result = $con->query($sql);

                    if (!$result) {
                        die("Invalid Query: " . $con->connect_error);
                    }

                    while ($row = $result->fetch_assoc()) {

                        echo "
                        <tr data-id='$row[foodId]'>
                            <td class-'select'><input type='checkbox' class='checkbox' name='selected[]' value='$row[foodId]'></td>
                            <td class='tdName'>$row[foodName]</td>
                            <td class='tdFoodDesc'>$row[foodDesc]</td>
                            <td class='tdPrice'>$row[price]</td>
                            <td class='tdImgPath'>$row[imgFile]</td>
                            <td class='tdImgPath'>$row[foodType]</td>
                            <td class='tdActions'>
                                <a href='./dashboard-edit.php?id=$row[foodId]'>Edit</a>
                                <button class='nostyle' name='action' value='delete:$row[foodId]' type='submit'>Delete</button>
                            </td>
                        </tr>
                        ";

                    }

                    ?>

                </tbody>
            </table>
        </form>
    </div>
    <script>

        "use-strict";

        document.querySelector(".bulkDel").addEventListener("click", (e) => {
            if (!confirm("Are you sure you want to delete <?php $numOfItems ?> items?")) {
                e.preventDefault();
            }
        });


        document.getElementById("selectAll").addEventListener("change", (e) => {
            let checkboxes = document.querySelectorAll(".checkbox");
            checkboxes.forEach((box) => {
                box.checked = e.currentTarget.checked;
            }, this);
        })
    </script>
</body>

</html>

<!--  -->