<?php 
    	session_start();
        $resto = $_SESSION['nom_resto'];

	   	$nom = $_POST["nom"];
	   	$descrip = $_POST["descrip"];
        $boisson= $_POST["boisson"];
        $prix= $_POST["prix"];
        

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
		//Requête d'insertion des données du formulaire
        $sql = "INSERT INTO menu (repas, boisson, descrip, prix, nom_resto) 
        Values ('$nom','$boisson','$descrip','$prix','$resto')";
            
        //Vérifier si la requête a été exécutée 
        if (mysqli_query($conn, $sql)) {
            header("Location: new_menu.php");
        }else{
            echo "<center>erreur d'ajout du menu".$sql."<br>".mysqli_error($conn)."</center>";
        }

        $conn->close();
    ?>