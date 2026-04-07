<?php
include "header.php";

if (isset($_SESSION["panier"]))
{
    unset($_SESSION["panier"]);
    echo "<script>";
    echo "alert('Votre panier a bien été supprimé');";
    echo "document.location.href = 'mon_panier.php';";
    echo "</script>";

}

include "footer.php";

?>