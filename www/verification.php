<?php 
    	session_start();
    	$_SESSION['flogin'] = $_POST["login"];

	   	$id = $_POST["login"];
	   	$mdp = $_POST["mdp"];
        $type= $_POST["type"];
        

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
		//Vérification puis connexion
		if(isset($id))
		{
            if($type == "Etudiant")
            {
                $requete = "SELECT count(*) FROM etudiant WHERE nom_etd LIKE '$id' AND mdp LIKE '$mdp' ";
			    $exec_requete = mysqli_query($conn, $requete);
			    $reponse = mysqli_fetch_array($exec_requete);
			    $count = $reponse['count(*)'];
			    // Si les coordonnées sont correctes
			    if ($count !=0) { 
				    header("Location: resto.php");
			    }
            }
            elseif ($type == "Restaurateur")
            {
                $requete = "SELECT count(*) FROM responsable WHERE nom_respo LIKE '$id' AND mdp LIKE '$mdp' ";
			    $exec_requete = mysqli_query($conn, $requete);
			    $reponse = mysqli_fetch_array($exec_requete);
			    $count = $reponse['count(*)'];
			    // Si les coordonnées sont correctes
			    if ($count !=0) { 
				    header("Location: dashresto.php");
			    }
            }
			    
            
		}else{
			header("Location: login.php");
		}
    ?>