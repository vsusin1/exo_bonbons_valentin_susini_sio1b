<?php

include "header.php";
include "connect.php";

$identifiant = htmlspecialchars($_POST["identifiant"]);
$mdp = md5($_POST["mdp"]);

$bdd = connection();

$prep = $bdd->prepare("SELECT * FROM admin WHERE login = ?;");

$prep->execute(array($identifiant));

$fetched = $prep->fetchAll(PDO::FETCH_OBJ);
$nb_lignes = count($fetched);


//var_dump($mdp);
//var_dump($fetched);
//exit();

if ($nb_lignes == 0)
{
	header("Location: admin.php?erreur=1");
}
else if ($nb_lignes > 1)
{
	echo "<div class='warn'> Une erreur a été détectée dans la base de données.<br>Veuillez contacter le webmaster.</div>";
}
else
{
	
	$row = $fetched[0];
	if ($row->mdp === $mdp)
	{
		$_SESSION["admin"] = $row->login;
		$_SESSION["autorisation"] = true;
		
		header("Location: accueil_admin.php");
	}
	else
	{	
		header("Location: admin.php?erreur=2");
	}
}
?>

<?php 
include "footer.php";
?>