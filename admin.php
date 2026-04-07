<?php
include "header.php";

$_SESSION["autorisation"] = false;

$erreur_msgs = array(
	1 => "Erreur: L'identifiant n'existe pas dans la base de données.",
	2 => "Erreur: Le mot de passe est invalide.",
	3 => "Erreur: Veuillez vous identifier pour avoir accès à cette page."
);
if (isset($_GET["erreur"]))
	$erreur = intval($_GET["erreur"]);
else
	$erreur = 0;
?>

	<?php include "navbar.php";  ?>
<div class="container text-center">
	<fieldset>
		<legend>Se connecter en tant qu'admin</legend>
		<form action="verif_admin.php" method="POST">
			<p>Identifiant</p>
			<input type="text" name="identifiant">
			<br>
			<p>Mot de passe</p>
			<input type="password" name="mdp">
			<br>
			<input type="submit" value="Connexion">
		</form>
		<a href="index.php">
			<button>Annuler</button>
		</a>
		<?php
			if ($erreur > 0) 
			{
				echo "<p class='error_msg'>";
				echo $erreur_msgs[$erreur];
				echo "</p>";
			}
		?>	
	</fieldset>
</div>

<?php
include "footer.php";
?>