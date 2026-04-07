<?php
include "header.php";

$id = $_GET["article"];

if (!isset($_SESSION['panier']))
{
	$_SESSION['panier'] = array();
}

if (isset($_SESSION['panier'][$id]))
{
	$_SESSION['panier'][$id]++;
}
else
{
	$_SESSION['panier'][$id] = 1;
}

$_SESSION['succes'] = "Le produit a été ajouté au panier!!!";

header("Location: index.php");
?>