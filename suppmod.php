<?php
	include "header.php";
	include "connect.php";
	
	if (!isset($_SESSION["autorisation"]) || empty($_SESSION["autorisation"]))
	{
		header("Location: admin.php?erreur=3");
	}
	
	$bdd = connection();
		
	$bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	
	
	if (!isset($_GET["recherche"]) || empty($_GET["recherche"]))
	{
		$req = "SELECT * FROM produit;";
		
		$prep = $bdd->prepare($req);
		$prep->execute();
	}
	else
	{
		$rech = htmlspecialchars(strtolower($_GET["recherche"]));
		
		$req = "SELECT * FROM produit WHERE lower(nom) LIKE :nom ;";
		
		$prep = $bdd->prepare($req);
		echo "Query string: ". $prep->queryString;
		$prep->execute(array("nom" => "%". $rech. "%"));
	}
		
		
	$produits = array();
		
	while ($produit = $prep->fetch(PDO::FETCH_OBJ))
	{
		array_push($produits, $produit);
	}
?>
<div class="container text-center">
    <?php include "navbar.php"; ?>
    <h1>Supprimer ou modifier la liste de bonbons:</h1>
    <?php
			$x = 0;
			$len = count($produits);
			
			for ($i = 0; $i < $len; $i++)
			{
				$prod = $produits[$i];
				if ($x == 0)
					echo "<div class='row'>";
				
		?>
    <div class="col">
        <div class="card">
            <?php echo "<img src='" . $prod->photo . "' class='card-img-top'>" ; ?>

            <div class="card-body">
                <h5 class="card-title">
                    <?php echo $prod->nom; ?>
                </h5>
                <p class="card-text">
                    <?php echo $prod->prix; ?>€
                </p>
                <?php
								echo "<a href='modif_form.php?modif=".$prod->id."' class='btn btn-success'>Modifier</a>";
								echo "<a href='supp_ok.php?supp=".$prod->id."' class='btn btn-danger' onclick='return confirm(\"Êtes-vous sûr-e de vouloir supprimer le bonbon ". $prod->nom."? Il sera supprimé pour toujours (un très long temps).\");'>Supprimer</a>";
							?>
            </div>
        </div>
    </div>
    <?php
			$x ++;
				
			if ($x == 4)
			{
				$x = 0;
				echo "</div>";
			}
		}
	?>
</div>