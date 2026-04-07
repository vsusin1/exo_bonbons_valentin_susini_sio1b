<?php
include "header.php";
include "navbar.php";

if (isset($_GET["article"]))
{
    $id = $_GET["article"];
}
else
{
    exit();
}

if(isset($_SESSION["panier"]))
{
	$_SESSION['panier'][$id]++;
}

header("Location: mon_panier.php");
?>