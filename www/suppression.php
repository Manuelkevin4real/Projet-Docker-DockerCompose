<?php
	session_start();
	$code = $_POST['nom'];

	//Nouvelle connexion au serveur et à la database
	$servername = "mysql";
	$username = "user";
	$password = "root";

	$conn = mysqli_connect($servername, $username, $password);
	mysqli_select_db($conn, "isiprojet");


	//Check de la connexion
	if($conn->connect_error)
	{
		die("Echec de la connexion :". $conn->connect_error);
	}

	//Requête de suppression des données
	$sql = "DELETE FROM menu WHERE code_repas='$code' ";
		
	//Vérifier si la requête a été exécutée 
	if (mysqli_query($conn, $sql)) {
		header("Location: resto_menu.php");
	}else{
		echo "<center> Erreur de suppression :".$sql."<br>".mysqli_error($conn)."</center>";
	}

	$conn->close();
?>
