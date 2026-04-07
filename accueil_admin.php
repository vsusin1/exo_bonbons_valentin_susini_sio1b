<?php
include "header.php";

if (!isset($_SESSION["autorisation"]) || empty($_SESSION["autorisation"]))
{
	header("Location: admin.php?erreur=3");
}

include "navbar.php";
?>


<div class="container text-center">
	<h2>Bienvenue sur la page admin!</h2>
	<div class="row">
		<div class="col">
			
		</div>
		<div class="col">
			<p>Cher admin, vous pouvez: </p>
			<div class="dropdown">
				<button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
					Sélectionnez le menu
				</button>
				<ul class="dropdown-menu">
					<li><a class="dropdown-item" href="ajouter.php">Ajouter un produit</a></li>
					<li><a class="dropdown-item" href="suppmod.php">Modifier/supprimer un produit</a></li>
				</ul>
			</div>
		</div>
	</div>

</div>

<?php
include "footer.php";
?>