<?php 
    	session_start();
/*
        $etudiant = $_SESSION['flogin'];
        $repas = $_SESSION['repas'] ;
	   	$heure = $_SESSION['heure'] ;
        $date = $_SESSION['date'];
        $mode = $_SESSION['payment'] ;
*/

        $etudiant = $_SESSION['flogin'];
        $nom = $_POST["nom"];
	   	$heure = $_POST["heure"];
        $date = $_POST["date"];
        $mode = $_POST["payment"];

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
        $sql = "INSERT INTO reserver (code_repas, nom_etd, date_reserv, heure_reserv, mode) 
        Values ('$nom','$etudiant','$date','$heure','$mode')";
            
        //Vérifier si la requête a été exécutée 
        if (mysqli_query($conn, $sql)) {
            header("Location: confirmation.php");
        }else{
            echo "<center>erreur d'ajout du menu".$sql."<br>".mysqli_error($conn)."</center>";
        }

        $conn->close();
    ?>