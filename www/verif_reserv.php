<?php 
    	session_start();
   
        $etudiant = $_SESSION['flogin'];
        $nom = trim($_POST["nom"]);

	   	$_SESSION['nom'] = $nom;
	   	$_SESSION['heure'] = $_POST["heure"];
        $_SESSION['date'] = $_POST["date"];
        $_SESSION['payment'] = $_POST["payment"];
        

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
/*
        $requete  = "SELECT code_repas FROM menu WHERE repas='$nom'";

        
        $exec_requete = mysqli_query($conn, $requete);
        $reponse = mysqli_fetch_array($exec_requete);
        $count = $reponse['code_repas'];
*/
        $sqli = mysqli_query($conn,"SELECT code_repas FROM menu WHERE repas='$nom'");
	    $tab = mysqli_fetch_assoc($sqli);
	    $code = $tab["code_repas"];

        if ($code !=0) { 
            $_SESSION['repas'] = $code ;
            header("Location: confirm_reserv.php");
        }else{
            echo "<center>erreur d'ajout du menu <br>".$nom, mysqli_error($conn)."</center>";
        }
        
/*
        $result = $conn->query($requete);

        if (mysqli_num_rows($result) > 0) {
            //Afficher tous les utilisateurs
            while($row = $result->fetch_assoc()){
                $_SESSION['repas'] = $row["code_repas"];
            }

            header("Location: confirm_reserv.php");
        }else {
            echo "";
        }
*/
        mysqli_close($conn);
?>
