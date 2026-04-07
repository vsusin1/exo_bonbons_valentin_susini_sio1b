<?php
include "header.php";
include "navbar.php";
include "connect.php";

$bdd = connection();
if (!isset($_SESSION['panier']))
{
	$_SESSION['panier'] = array();
}

$totalHT = 0;
$fraisPort = 5;
?>

<div class="container text-center">
    <div>
        <h2>Mon panier</h2>
    </div>
    <?php 
	
	if (count($_SESSION['panier']) == 0)
	{
		?>
    <h3>Votre panier est vide...</h3>
    <img src="Images/panier_vide.png" style="width: 250px; height: 250px;"
        alt="le panier est vide, le bonhomme est pas content">
    <?php
	}
	else
	{

		?>


    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">Produit</th>
                <th scope="col">Prix Unit.</th>
                <th scope="col">Quantité</th>
                <th scope="col">Montant</th>
                <th scope="col">Ajouter</th>
                <th scope="col">Réduire</th>
            </tr>
        </thead>
        <tbody>
            <?php
			foreach ($_SESSION["panier"] as $id => $qte)
			{	
				$req = "SELECT * FROM produit WHERE id = ".$id.";";

				$reponse = $bdd->query($req);
				$obj = $reponse->fetch(PDO::FETCH_OBJ);
				
				$totalHT += $obj->prix * $qte;

				?>
            <tr>
                <td><?php echo $obj->nom; ?></td>
                <td><?php echo $obj->prix; ?> €</td>
                <td><?php echo $qte; ?></td>
                <td><?php echo round($obj->prix * $qte, 2); ?> €</td>
                <td><a class="btn plus_minus" href="ajoute1_panier.php?article=<?php echo $obj->id; ?>">+</a></td>
                <td><a class="btn plus_minus" href="retire1_panier.php?article=<?php echo $obj->id; ?>">-</a></td>
            </tr>
            <?php
			}?>
        </tbody>
        <?php
				$TVA = 0.196 * $totalHT;
				$fraisPort = sqrt(floor($totalHT));
				if ($fraisPort < 5)
					$fraisPort = 5;
				$totalTTC = $TVA + $totalHT + $fraisPort;
			?>

    </table>
</div>
<div class="container text-right">

    <table class="table table-striped">
        <thead></thead>
        <tbody>
            <tr>
                <th scope="row">Total HT</th>
                <td><?php echo round($totalHT, 2); ?>€</td>
            </tr>
            <tr>
                <th scope="row">TVA (19.6%)</th>
                <td><?php echo round($TVA, 2); ?>€</td>
            </tr>
            <tr>
                <th scope="row">Frais de port</th>
                <td><?php echo round($fraisPort, 2); ?>€</td>
            </tr>
            <tr>
                <th scope="row">Total TTC</th>
                <td><?php echo round($totalTTC, 2); ?>€</td>
            </tr>
        </tbody>
    </table>
    <a href="index.php" class="btn btn-primary">
        Continuer mes achats
    </a>
    <a href="vider_panier.php" class="btn btn-danger"
        onclick="return confirm('Êtes-vous sûr de vouloir vider votre panier?');">
        Vider le panier
    </a>
    <a href="payer.php" class="btn btn-primary">
        Payer
    </a>
</div>

<?php
	}
include "footer.php";
?>