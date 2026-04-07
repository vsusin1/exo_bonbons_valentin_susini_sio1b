<?php
	
	include "header.php";
	include "connect.php";
	
	if (!isset($_SESSION["autorisation"]) || empty($_SESSION["autorisation"]))
	{
		header("Location: admin.php?erreur=3");
	}
?>
<?php
	$prod_modif = $_GET["modif"];
		
	$bdd = connection();
		
	$bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		
	$req = "SELECT * FROM produit WHERE produit.id = ".$prod_modif.";";
	
	
	$res = $bdd->query($req);
	while ($prod = $res->fetch(PDO::FETCH_OBJ))
	{
		$nom = $prod->nom;
		$prix = $prod->prix;
		$photo = $prod->photo;
	}
	
	$_SESSION["id_prod"] = $prod_modif;
	
?>

<div class="container text-center">
    <?php include "navbar.php"; ?>
    <fieldset>
        <legend>Modifier un bonbon</legend>
        <form action="modif_ok.php" method="POST" enctype="multipart/form-data">
            <label for="nouv_nom">Nouveau nom du produit</label>
            <input type="text" name="nouv_nom" value="<?php echo $nom; ?>">
            <br>
            <label for="nouv_prix">Nouveau prix du produit</label>
            <input type="number" step="0.01" name="nouv_prix" value="<?php echo $prix; ?>">
            <br>
            <label for="nouv_photo">Nouvelle photo du produit</label>
            <input type="file" name="nouv_photo" value="<?php echo $photo; ?>">
            <br>
            <input type="submit" value="Valider les modifications">
        </form>
    </fieldset>
</div>

<?php include "footer.php"; ?>