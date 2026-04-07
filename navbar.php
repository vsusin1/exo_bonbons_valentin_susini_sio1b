<?php

$connecte = isset($_SESSION["autorisation"]) && !empty($_SESSION["autorisation"]) && !empty($_SESSION["admin"]);
if ($connecte)
{
	$connexion_str = "Déconnexion";
	$conn_deconn_lien = "logout.php";
	
}
else
{
	$connexion_str = "Se connecter";
	$conn_deconn_lien = "admin.php";
}

$nb_articles = 0;
if (isset($_SESSION["panier"]))
{
	foreach ($_SESSION["panier"] as $k => $v)
	{
		$nb_articles += $v;
	}
}	
?>

<style>
	#barre_menu {
		padding: 20px;
		background-color: rgb(241, 243, 255);
		width: 100vw;
		border-radius: 5px;
		margin-top: 10px;
	}

	.nav_link {
		font-size: 24px;
	}
</style>

<div class="container text-center" id="barre_menu"> 
	<div class="row">
		<div class="col">
			<a class="nav-link active" href="index.php">Accueil</a>
		</div>
		
		<?php
		
			if ($connecte)
			{	
				echo "<div class='col'>";
				echo "<a class='nav-link active' href='accueil_admin.php'>Accueil admin</a>";
				echo "</div>";
			}
		?>
		<div class="col">
			<a class='nav-link active' href='mon_panier.php'>Mon Panier (<?php echo $nb_articles; ?>)</a>
		</div>
		<div class="col">
			<?php
				echo "<a class='nav-link active' href='".$conn_deconn_lien."'>". $connexion_str . "</a>";
			?>
		</div>
		<div class="col">
			<form action="" method="GET">
				<input placeholder="Rechercher..." name="recherche">
				<input type="submit" value="Recherche">
			</form>
		</div>
	</div>
</div>