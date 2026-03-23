<?php
	session_start();
	$code = $_POST["code"];
    $statut = $_POST["new"];
    
	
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

	$ssl  = " UPDATE reserver SET statut='$statut' WHERE id='$code'";
	
	if (mysqli_query($conn, $ssl)) {
		header("Location: liste.php");
	}
	$conn->close();

?>