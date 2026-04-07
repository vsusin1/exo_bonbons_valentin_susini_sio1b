<?php
	
	include "header.php";
	include "connect.php";
	
	$id_prod = $_SESSION["id_prod"];
	
	$nouv_nom = $_POST["nouv_nom"];
	$nouv_prix = $_POST["nouv_prix"];
	$nouv_photo = $_FILES["nouv_photo"];
	
	$photo_lien = basename($_FILES["nouv_photo"]["name"]);
	$chem_dest = "Images/". $photo_lien;
	
	$could = move_uploaded_file($_FILES["nouv_photo"]['tmp_name'], $chem_dest);
		
	
	$bdd = connection();
	
	$sql1 = "UPDATE produit SET nom='".$nouv_nom."' WHERE id=".$id_prod.";"; 
	$sql2 = "UPDATE produit SET prix='".$nouv_prix."' WHERE id=".$id_prod.";"; 
	$sql3 = "UPDATE produit SET photo='".$chem_dest."' WHERE id=".$id_prod.";"; 
		
	try
	{
		$res1 = $bdd->exec($sql1); 
		$res2 = $bdd->exec($sql2); 
		
		if (!empty($_FILES["nouv_photo"]["name"]))
		{
			$res3 = $bdd->exec($sql3);
		}
	}
	catch (PDOException $e)
	{
		echo "Erreur dans la requête: <br>" . $e->getMessage();
	}
	
	header("Location: suppmod.php");
?>