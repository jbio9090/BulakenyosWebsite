<?php

$mime_types = ["image/jpg", "image/jpeg", "image/png", "image/webp"];
function redirectMessage($error)
{
    $_SESSION["formRes"] = $error;
    header("Location: reviews.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    session_start();

    if (
        !isset($_POST['csrf_token']) ||
        !isset($_SESSION['csrf_token']) ||
        $_POST['csrf_token'] !== $_SESSION['csrf_token']
    ) {
        http_response_code(403);
        die("Invalid CSRF token");
    }


    if (!empty($_POST["full_name"])) {
        die("Bot detected");
    }

    if (isset($_FILES["imgInput"]) && $_FILES['imgInput']['error'] === UPLOAD_ERR_OK) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($_FILES["imgInput"]["tmp_name"]);
        if (!in_array($_FILES["imgInput"]["type"], $mime_types)) {
            redirectMessage("Only .png, .jpg, and .webp are allowed");
        }
    }


    if ($_FILES["imgInput"]["size"] > 2097152) {
        redirectMessage("Image file cannot exceed 2MB");
    }


    $username = filter_var($_POST["username"], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $message = filter_var($_POST["message"], FILTER_SANITIZE_STRING);

    $id = substr(uniqid(rand()), 0, 20);

    $sql = "";
    $types = "sssss";
    $filename = null;

    if (isset($_FILES["imgInput"]) && $_FILES['imgInput']['error'] === UPLOAD_ERR_OK) {

        $pathinfo = pathinfo($_FILES["imgInput"]["name"]);
        $base = "img_" . $id;
        $filename = $base . "." . $pathinfo["extension"];

        $sql = "
        INSERT INTO reviewsPending (id, username, email, message, imgFile)
        VALUES (?, ?, ?, ?, ?)
        ";

    } else {

        $sql = "
        INSERT INTO reviewsPending (id, username, email, message, imgFile)
        VALUES (?, ?, ?, ?, ?)
        ";

        $filename = null;
    }


    require_once("./includes/db.php");


    $stmt = $con->prepare($sql);

    if ($stmt->error) {
        $stmt->close();
        header("Location: ./reviews.php");
    }

    $stmt->bind_param($types, $id, $username, $email, $message, $filename);
    $stmt->execute();

    if ($stmt->error) {
        $stmt->close();
        exit($stmt->error);
        // header("Location: ./reviews.php");
    }

    
    if (!empty($filename)) {
        $destination = "./res/images/pfp/temp/" . $filename;
        if (!move_uploaded_file($_FILES["imgInput"]["tmp_name"], $destination)) {
            exit("File can't be saved to the server");
        }
    }


    redirectMessage("Review successfully sent. It will be under review before being posted. Thank you for your feedback!");

}
