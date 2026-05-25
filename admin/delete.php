<?php

require_once('../includes/auth.php');
require_admin_login();

if ( isset($_POST["foodId"])) {

    $foodId = $_POST["foodId"];
    require_once("../includes/db.php");

    $stmt = $con->prepare("DELETE FROM menu WHERE foodId = ?");
    $stmt->bind_param("i", $foodId);
    $stmt->execute();
}

header("Location: ./dashboard-menu.php");
exit;

?>