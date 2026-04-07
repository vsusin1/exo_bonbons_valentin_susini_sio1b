<?php

DEFINE("HOST", "localhost");
DEFINE("DBNAME", "bonbons");
DEFINE("USER", "root");
DEFINE("PW", "");

function connection()
{
	try 
	{
		$connect = new PDO("mysql:host=" . HOST . ";dbname=". DBNAME, USER, PW );
	}
	catch (PDOException $e)
	{
		echo "Problème de connexion à la base de données.<br>";
		$connect = null;
	}
	return $connect;
}

?>