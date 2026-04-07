<?php
	include "header.php";
	include "connect.php";
	
	
	if (!isset($_SESSION["autorisation"]) || empty($_SESSION["autorisation"]))
	{
		header("Location: admin.php?erreur=3");
	}
	
	$prod_supp = $_GET["supp"];
		
	$bdd = connection();
		
	$bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		
	$req = "DELETE FROM produit WHERE produit.id = ".$prod_supp.";";
	
	try
	{
		$res = $bdd->exec($req);
		echo "Produit retiré (id: " . $prod_supp . ") <br>";
	}
	catch (PDOException $e)
	{
		echo "Erreur dans la requête :<br>" . $e->getMessage();
	}

	header("Location: suppmod.php");

	include "footer.php";
?>