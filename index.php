<?php
	include "header.php";
	include "connect.php";
	
?>

<style>
	.card-bonbons 
	{
		margin-bottom: 10px;
	}
</style>

<div class="container text-center">
	<?php
		include "navbar.php";
		
		if (!empty($_SESSION["succes"]))
		{
		?>
			<div class="alert alert-success" role="alert" data-auto-dismiss="2000">
				<?php echo $_SESSION['succes']; ?>
			</div>
<?php
		}
	unset($_SESSION["succes"]);
		
		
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
	
    <h1>Liste de bonbons</h1>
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
					<div class="card card-bonbons">
						<?php echo "<img src='" . $prod->photo . "' class='card-img-top'>" ; ?>
						
						<div class="card-body">
							<h5 class="card-title">
								<?php echo $prod->nom; ?>
							</h5>
							<p class="card-text">
								<?php echo $prod->prix; ?>€
							</p>
							<a href="ajout_panier.php?article=<?php echo $prod->id?>"  class="btn btn-primary">Ajouter au panier</a>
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
<?php include "footer.php"; ?>