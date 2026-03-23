<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EyangEats - Plateforme de restauration universitaire</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="css/css_resto.css" rel="stylesheet">
    <link href="css/css_index.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<section class="restaurant-header">
    <div class="container">
        <div class="restaurant-info">
            <h1>Choisissez un menu et reservez dès maintenant !</h1>
        </div>
       
    </div>
</section>

<section class="menu-section">
    <div class="container">
        <div class="menu-categories">
            <button class="category-btn active"><a href="reservation.php" class="back-link">
                    <i class=""></i> Reserver
                </a></button>
        </div>
        
        <div class="menu-items">
                                <h3>Plats disponibles</h3>
                                <div class="items-grid">
                
                    <?php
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

                        //Requete d'affichage des utilisateurs

                        $requete  = "SELECT code_repas, repas, boisson, nom_resto, descrip, prix FROM menu ";
                        $result = $conn->query( $requete);
                    
                        if (mysqli_num_rows($result) > 0) {
                        //Afficher tous les utilisateurs
                        echo "";
                        while($row = $result->fetch_assoc()){
                            echo "
                            
                                    <div class=menu-item>
                                        <div class=item-info>
            
                                            <h4 name=repas>".$row["repas"]."</h4>
                                            <p name=descrip class=item-description>".$row["descrip"]."</p>
                                            <h5 name=resto>".$row["nom_resto"]."</h5>
                                            <span name=prix class=item-price>".$row["prix"]."</span>
                                            
                                            
                                        </div>
                                    </div>
                             
                            ";
                        }
                        echo "";
                        }else {
                        echo "";
                        }

                        mysqli_close($conn);
                    ?>         
                </div>
            </div>                         
                   
                
                <!-- Plus d'éléments de menu... -->
            
    </div>
</section>


</body>
</html>