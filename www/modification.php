<?php
	session_start();
	$code = $_POST["nom"];
    $descrip = $_POST["descrip"];
    $boisson = $_POST["boisson"];
    $prix = $_POST["prix"];
	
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

	$ssl  = " UPDATE menu SET descrip='$descrip', boisson='$boisson', prix='$prix' WHERE code_repas='$code'";
	
	if (mysqli_query($conn, $ssl)) {
		header("Location: resto_menu.php");
	}
	$conn->close();

?>