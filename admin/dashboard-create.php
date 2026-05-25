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
$imgFile = "";

if (isset($_SESSION["formRes"])) {
    $errorMessage = $_SESSION["formRes"];
} else {
    $errorMessage = "";
}

$successMessage = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid CSRF token");
    }

    $foodName = $_POST["foodName"];
    $foodDesc = $_POST["foodDesc"];
    $price = $_POST["price"];
    $foodType = $_POST["foodType"];
    $destination = $_FILES["imgInput"]["tmp_name"];

    $filename = null;
    $sql = "";


    if (isset($_FILES["imgInput"]) && $_FILES['imgInput']['error'] === UPLOAD_ERR_OK) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($_FILES["imgInput"]["tmp_name"]);

        if (!in_array($_FILES["imgInput"]["type"], $mime_types)) {
            redirectMessage("Only .png, .jpg, and .webp are allowed");
        }

        if ($_FILES["imgInput"]["size"] > 2097152) {
            redirectMessage("Image file cannot exceed 2MB");
        }

        $pathinfo = pathinfo($_FILES["imgInput"]["name"]);
        $base = "img_" . $foodName . "_" . uniqid();
        $filename = $base . "." . $pathinfo["extension"];
    }

    $sql = "
        INSERT INTO reviews (id, username, email, message, imgFile)
        VALUES (?, ?, ?, ?, ?)
        ";


    do {

        if (empty($foodName) || empty($price)) {
            $errorMessage = "Name and price are required";
            break;
        }


        $stmt = $con->prepare("INSERT INTO menu (foodName, foodDesc, price, foodType, imgFile) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $foodName, $foodDesc, $price, $foodType, $filename);
        $stmt->execute();

        if ($stmt->error) {
            $errorMessage = "Invalid input";
            $stmt->close();
            break;
        }

        if (!empty($filename)) {
            $destination = "./../res/images/menu/" . $filename;
            if (!move_uploaded_file($_FILES["imgInput"]["tmp_name"], $destination)) {
                exit("File can't be saved to the server");
            }
        }

        $successMessage = "Item '$foodName' added to the menu";

        // insert
        $foodName = "";
        $foodDesc = "";
        $price = "";
        $foodType = "";
        $filename = "";
        $destination = "";

        $stmt->close();

        header("Location: dashboard-menu.php");
        exit();


    } while (false);

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Add</title>
</head>

<body>

    <form method="post" class="addForm" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <h2>Add Item</h2>

        <div class="previewImg">
            <div class="imgContainer">
                <p class="pfpLabel">Food Image</p>
                <img id="foodImg" src="<?php $destination ?>">
            </div>

            <input type="file" name="imgInput" class="imgInput"
                accept=".png, .jpg, .jpeg, .webp, image/png, image/jpg, image/png">
        </div>

        <input type="text" name="foodName" value="<?php echo $foodName ?>" placeholder="Food Name" required>
        <input type="number" name="price" value="<?php echo $price ?>" placeholder="Food Price (Numbers only)" required>
        <input type="text" name="foodType" value="<?php echo $foodType ?>" placeholder="Food Type" required>
        <textarea type="text" name="foodDesc" placeholder="Food Description"><?php echo $foodDesc ?></textarea>

        <div class="formBtnContainer">
            <button type="submit">Add</button>
            <button type="button" action="dashboard-menu.php" class="cancelBtn"
                onclick="window.location.href='./dashboard-menu.php'">Cancel</button>
        </div>


    </form>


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

    <?php

    if (!empty($successMessage)) {
        echo "<div class='success message'> $successMessage </div>";
    } else if (!empty($errorMessage)) {
        echo "<div class='error message'> $errorMessage </div>";
    }

    ?>


</body>

</html>