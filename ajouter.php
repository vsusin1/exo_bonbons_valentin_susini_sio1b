<?php
	include "header.php";
	include "connect.php";
	
	if (!isset($_SESSION["autorisation"]) || empty($_SESSION["autorisation"]))
	{
		header("Location: admin.php?erreur=3");
	}
?>
<div class="container text-center">
    <?php include "navbar.php"; ?>

    <fieldset>
        <legend>Ajouter un nouveau produit</legend>
        <form action="ajouter.php" method="POST" enctype="multipart/form-data">
            <label for="nom_produit">Nom du produit:</label>
            <input type="text" name="nom_produit">
            <br />
            <label for="prix_produit">Prix du produit:</label>
            <input type="number" name="prix_produit" step="0.01">
            <br />
            <label for="photo_produit">Image du produit:</label>
            <input type="file" name="photo_produit" accept="image/*">
            <br />
            <input type="submit" value="Enregistrer">
        </form>
    </fieldset>
</div>
<?php 
	if (!empty($_POST["nom_produit"]) && !empty($_POST["prix_produit"]) && !empty($_FILES["photo_produit"]))
	{
		$nom = $_POST["nom_produit"];
		$nom = htmlspecialchars($nom);
		
		$prix = $_POST["prix_produit"];
		$prix = htmlspecialchars($prix);
		
		
		$photo_lien = basename($_FILES["photo_produit"]["name"]);
		$chem_dest = "Images/". $photo_lien;
	
		$could = move_uploaded_file($_FILES["photo_produit"]['tmp_name'], $chem_dest);
		
		$bdd = connection();
		
		$bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		
		$prep = $bdd->prepare("INSERT INTO produit (nom, prix, photo) VALUES (?, ?, ?);");
		
		try
		{
			$res = $prep->execute(array($nom, $prix, $chem_dest));
			echo $res . " : Produit ajouté<br>";
		} catch (PDOException $e)
		{
			echo "Erreur dans la requête <i>".$req."</i>:<br>" . $e->getMessage();
		}
		//header("Location: index.php");
	}
?>
<?php include "footer.php"; ?>