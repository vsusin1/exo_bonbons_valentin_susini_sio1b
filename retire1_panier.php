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
	$_SESSION['panier'][$id]--;
}

// si la quantité d'un produit tombe à zéro, alors on l'enlève du panier
if ($_SESSION['panier'][$id] <= 0)
{
    unset($_SESSION['panier'][$id]);
}

header("Location: mon_panier.php");
?>