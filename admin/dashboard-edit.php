<?php

require_once('../includes/auth.php');
require_admin_login();

require_once("../includes/db.php");

function redirectMessage($error)
{
    $_SESSION["formRes"] = $error;
}

$mime_types = ["image/jpg", "image/jpeg", "image/png", "image/webp"];

$foodName = "";
$foodDesc = "";
$price = "";
$foodName = "";
$foodType = "";
$filename = "";
$id = "";

$errorMessage = "";
$successMessage = "";


if ($_SERVER["REQUEST_METHOD"] == "GET") {


    if (!isset($_GET["id"])) {
        header("Location: ./dashboard-menu.php");
        exit();
    }

    $id = $_GET["id"];


    $stmt = $con->prepare("SELECT * FROM menu WHERE foodId = ?");

    if ($stmt->error) {
        $stmt->close();
        header("Location: ./dashboard-menu.php");
        exit;
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();


    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        header("Location: ./dashboard-menu.php");
        exit;
    }

    $foodName = $row["foodName"];
    $foodDesc = $row["foodDesc"];
    $price = $row["price"];
    $foodType = $row["foodType"];
    $filename = 'Default_menu.png';
    $id = $row["foodId"];

    if (!empty($row['imgFile'])) {
        $filename = $row['imgFile'];
    }

    $destination = "./../res/images/menu/" . $filename;


    $stmt->close();
    // echo $stmt->num_rows();
} else {

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid CSRF token");
    }

    $foodName = $_POST["foodName"];
    $foodDesc = $_POST["foodDesc"];
    $price = $_POST["price"];
    $foodType = $_POST["foodType"];
    $id = $_POST["foodId"];

    $destination = "./../res/images/menu/";
    $filename = null;

    do {
        if (empty($foodName) || empty($price)) {
            $errorMessage = "Name and price are required";
            break;
        }

        $updateImage = false;
        $filename = null;

        var_dump($_FILES);

        if (isset($_FILES["imgInput"]) && $_FILES['imgInput']['error'] === UPLOAD_ERR_OK) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime_type = $finfo->file($_FILES["imgInput"]["tmp_name"]);

            if (!in_array($finfo, $mime_types)) {
                $errorMessage = "Only .png, .jpg, and .webp are allowed";
            }

            if ($_FILES["imgInput"]["size"] > 2097152) {
                $errorMessage = "Image file cannot exceed 2MB";
            }

            $pathinfo = pathinfo($_FILES["imgInput"]["name"]);
            $base = "img_" . $foodName . "_" . uniqid();
            $filename = $base . "." . $pathinfo["extension"];



            if (!move_uploaded_file($_FILES["imgInput"]["tmp_name"], $destination . $filename)) {
                $errorMessage = "Failed to move uploaded file";
                break;
            }

            $statement = $con->prepare("Select imgFile from menu WHERE foodId = ?");
            $statement->bind_param("i", $id);
            $statement->execute();
            $statement->bind_result($oldImg);
            $statement->fetch();
            $statement->close();

            if ($oldImg && file_exists($destination . $oldImg)) {
                unlink($destination . $oldImg);
            }

            $updateImage = true;
        }


        if ($updateImage) {
            $sql = "UPDATE menu
            SET foodName = ?, foodDesc = ?, price = ?,
            foodType = ?, imgFile = ?
            WHERE foodId = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param('ssdssi', $foodName, $foodDesc, $price, $foodType, $filename, $id);
        } else {
            $sql = "UPDATE menu
            SET foodName = ?, foodDesc = ?, price = ?,
            foodType = ? WHERE foodId = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param('ssdsi', $foodName, $foodDesc, $price, $foodType, $id);
        }

        if (!$stmt) {
            $stmt->close();
            header("Location: ./dashboard-menu.php");
            exit;
        }

        $stmt->execute();

        if ($stmt->error) {
            $errorMessage = "Execute failed: " . $stmt->error;
            break;
        }

        if ($stmt->affected_rows == 0) {
            $errorMessage = "No rows updated " . $id;
            $errorMessage = $stmt->error;
            break;
        }

        $successMessage = "Item updated";

        $stmt->close();

        header("Location: ./dashboard-menu.php");
        exit;
    } while (false);



}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Edit</title>
</head>

<body>

    <form method="post" class="addForm" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <h2>Update Item</h2>

        <div class="previewImg">
            <div class="imgContainer">
                <p class="pfpLabel">Food Image</p>
                <img id="foodImg" src='<?php echo $destination ?>'>
            </div>

            <input type="file" name="imgInput" class="imgInput"
                accept=".png, .jpg, .jpeg, .webp, image/png, image/jpg, image/png">
        </div>

        <input type="hidden" name="foodId" value="<?php echo $id ?>">
        <input type="text" name="foodName" value="<?php echo $foodName ?>" placeholder="Food Name" required>
        <input type="number" name="price" value="<?php echo $price ?>" placeholder="Food Price (Numbers only)"
            step="any" required>
        <input type="text" name="foodType" value="<?php echo $foodType ?>" placeholder="Food Type" list="foodTypes"
            required>

        <textarea type="text" name="foodDesc" placeholder="Food Description"><?php echo $foodDesc ?></textarea>

        <div class="formBtnContainer">
            <button type="submit">Update</button>
            <button type="button" action="dashboard-menu.php" class="cancelBtn"
                onclick="window.location.href='./dashboard-menu.php'">Cancel</button>
        </div>


    </form>

    <?php

    if (!empty($successMessage)) {
        echo "<div class='success message'> $successMessage </div>";
    } else if (!empty($errorMessage)) {
        echo "<div class='error message'> $errorMessage </div>";
    }

    ?>

    <script>
        "use-strict";

        document.querySelector(".imgInput").addEventListener("change", (e) => {
            if (e.target.files[0] > 2097152) {
                alert("File size cannot exceed 2MB");
                e.target.value = "";
            }

            const pfp = document.getElementById("foodImg");
            pfp.src = URL.createObjectURL(e.target.files[0]);
            pfp.onload = function () {
                URL.revokeObjectURL(pfp.src);
            }
        });
    </script>


</body>

</html>