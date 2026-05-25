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
    $destination = "./../res/images/pfp/temp/";

    if (strpos($action, "delete") === 0) {

        $sql = "";
        $destination = "./../res/images/pfp/temp/";
        $deleteSql = "DELETE FROM reviewsPending WHERE id = ?";

        // Determine which table to use
        if (str_contains($action, "deleteApproved:")) {
            $reviewId = str_replace('deleteApproved:', '', $action);
            $sql = "SELECT imgFile FROM reviewsApproved WHERE id = ?";
            $destination = "./../res/images/pfp/";
            $deleteSql = "DELETE FROM reviewsApproved WHERE id = ?";
        } elseif (str_contains($action, "delete:")) {
            $reviewId = str_replace('delete:', '', $action);
            $sql = "SELECT imgFile FROM reviewsPending WHERE id = ?";
        } else {
            $resultMessage = "Invalid delete action.";
            return;
        }

        // Make sure reviewId is set
        if (empty($reviewId)) {
            $resultMessage = "Invalid Review ID.";
        } else {
            // Get image path and delete file
            $getImg = $con->prepare($sql);
            if (!$getImg) {
                $resultMessage = "Prepare failed: " . $con->error;
            } else {
                $getImg->bind_param("s", $reviewId);
                $getImg->execute();
                $result = $getImg->get_result();
                while ($row = $result->fetch_assoc()) {
                    $filePath = $destination . $row['imgFile'];
                    if (file_exists($filePath) && !empty($row['imgFile'])) {
                        unlink($filePath);
                        $resultMessage = "Deleted image: " . $row['imgFile'];
                    }
                }
                $getImg->close();
            }

            // Delete database record
            $stmt = $con->prepare($deleteSql);
            if (!$stmt) {
                $resultMessage = "Prepare failed: " . $con->error;
            } else {
                $stmt->bind_param("s", $reviewId);
                $stmt->execute();

                if ($stmt->affected_rows > 0) {
                    $resultMessage .= "<br>One item deleted successfully.";
                } else {
                    $resultMessage .= "<br>No item found with ID: $reviewId";
                }

                $stmt->close();
            }

        }
    } else if ($action === "bulk") {


        if (!empty($_POST['selected'])) {

            $selectedIds = array_filter($_POST['selected'], 'is_string');
            $idList = implode(', ', $selectedIds);
            $numOfItems = count($selectedIds);

            echo $numOfItems;
            do {

                if ($numOfItems == 0) {
                    $resultMessage = "No items selected for bulk delete.";
                    break;
                }

                $placeholders = implode(',', array_fill(0, $numOfItems, '?'));
                $sql = "DELETE FROM reviewsPending WHERE id IN ($placeholders)";


                $stmt = $con->prepare($sql);

                if (!$stmt) {
                    die("Prepare failed: " . $con->error);
                }

                $types = str_repeat("s", $numOfItems);
                $resultMessage = "Bulk selected IDs: " . $idList . " (" . $numOfItems . " items) (types: " . $types . " )";

                $getImg = $con->prepare("SELECT imgFile FROM reviewsPending WHERE id IN ($placeholders)");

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

    } else if (strpos($action, "approve") === 0) {

        $reviewId = str_replace('approve:', '', $action);

        $stmt = $con->prepare("SELECT * FROM reviewsPending WHERE id = ?");

        if (!$stmt) {
            exit("error");
        }

        $stmt->bind_param('s', $reviewId);
        $stmt->execute();

        $result = $stmt->get_result();
        $stmt->close();

        while ($row = $result->fetch_assoc()) {

            $filename = $row['imgFile'];


            if (file_exists($destination . $filename) && !empty($filename)) {
                rename(
                    "./../res/images/pfp/temp/" . $filename,
                    "./../res/images/pfp/" . $filename
                );
            }

            $insert = $con->prepare("INSERT INTO reviewsApproved (id, username, email, message, imgFile, reviewSubmitted)
            VALUES (?, ?, ?, ?, ?, ?)");

            if (!$insert) {
                exit("error cant prepare");
            }

            $insert->bind_param("ssssss", $row['id'], $row['username'], $row['email'], $row['message'], $row['imgFile'], $row['reviewSubmitted']);
            $resultMessage = "Review from '$row[username]' has been approved";
            $insert->execute();
            $insert->close();


            $con->query("DELETE FROM reviewsPending WHERE id = '$reviewId'");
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
                <h2>Reviews</h2>
                <button type="submit" class="bulkDel linkBtn" name="action" value="bulk">
                    <svg xmlns="http://www.w3.org/2000/svg" height="18px"
                        viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path fill="currentColor"
                            d="M135.2 17.7L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-7.2-14.3C307.4 6.8 296.3 0 284.2 0L163.8 0c-12.1 0-23.2 6.8-28.6 17.7zM416 128L32 128 53.2 467c1.6 25.3 22.6 45 47.9 45l245.8 0c25.3 0 46.3-19.7 47.9-45L416 128z" />
                    </svg>
                    Delete
                </button>

            </div>

            <table id="pending">
                <h3 class="br">Pending</h3>
                <tbody>
                    <tr>
                        <th><input type='checkbox' name='selected[]' id="selectAll" data-table='1'></th>
                        <th>Name</th>
                        <th>Review</th>
                        <th>Email</th>
                        <th>Image File</th>
                        <th>Date Submitted</th>
                        <th>Action</th>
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
                            <td class='tdActions'>
                                <button class='nostyle' name='action' value='approve:$row[id]' type='submit'>Approve</button>
                                <button class='nostyle' name='action' value='delete:$row[id]' type='submit'>Delete</button>
                            </td>
                        </tr>
                        ";

                    }

                    ?>

                </tbody>
            </table>

            <table id="approved">
                <h3 class="br">Approved</h3>
                <tbody>
                    <tr>
                        <th>Name</th>
                        <th>Review</th>
                        <th>Email</th>
                        <th>Image File</th>
                        <th>Date Submitted</th>
                        <th>Action</th>
                    </tr>


                    <?php

                    $sql = "SELECT * FROM reviewsApproved";

                    $result = $con->query($sql);

                    if (!$result) {
                        die("Invalid Query: " . $con->connect_error);
                    }

                    while ($row = $result->fetch_assoc()) {
                        // <td class-'select'><input type='checkbox' class='checkbox' name='selected[]' value='approved:$row[id]' data-table='2'></td>
                        echo "
                        <tr data-id='$row[id]'>

                            <td class='tdName'>$row[username]</td>
                            <td class='tdFoodDesc'>$row[message]</td>
                            <td class='tdemail'>$row[email]</td>
                            <td class='tdImgPath'>$row[imgFile]</td>
                            <td class='tdDate'>$row[reviewSubmitted]</td>
                            <td class='tdActions'>
                                <button class='nostyle' name='action' value='deleteApproved:$row[id]' type='submit'>Delete</button>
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
                if (box.dataset.table == e.currentTarget.dataset.table) {
                    box.checked = e.currentTarget.checked;
                }
            }, this);
        })
    </script>
</body>

</html>

<!--  -->