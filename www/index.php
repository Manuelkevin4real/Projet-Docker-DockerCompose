<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EyangEats - Plateforme de restauration universitaire</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="css/css_index.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Header/Navigation -->
    <header class="main-header">
        <div class="container">
            <a href="index.html" class="logo">EyangEats</a>
            <nav class="main-nav">
                <ul>
                    <li><a href="#restaurants">Restaurants</a></li>
                    <li><a href="#how-it-works">Comment ça marche ?</a></li>
                    <li><a href="menu_index.php">Explorer les menus</a></li>
                    <li class="auth-links">
                        <a href="login.php" class="btn btn-outline">Connexion</a>
                        <a href="register.php" class="btn btn-primary">Inscription</a>
                    </li>
                </ul>
            </nav>
            <button class="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Votre cantine universitaire, réinventée</h1>
                <p>Découvrez, commandez et réservez vos plats préférés sur EYANG en quelques clics.</p>
                <div class="cta-buttons">
                    <a href="register.php?role=student" class="btn btn-primary btn-large">Je suis étudiant</a>
                    <a href="register.php?role=restaurant" class="btn btn-secondary btn-large">Je suis restaurateur</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="logo.jpg" alt="Livraison de nourriture">
            </div>
        </div>
    </section>

    <!-- Restaurants Section -->
    <section id="restaurants" class="restaurants-section">
        <div class="container">
            <h2>Restaurants partenaires</h2>
            <div class="restaurants-grid">
                <!-- Les éléments de restaurant seront générés dynamiquement -->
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
				          

				            $requete  = "SELECT nom_resto FROM Restaurant ";
				            $result = $conn->query( $requete);
		
                            if (mysqli_num_rows($result) > 0) {
                                //Afficher tous les utilisateurs
                                while($row = $result->fetch_assoc()){
                                    echo "<div class=restaurant-card>
                                    <div class=restaurant-image style=background-image: url(food.jpg);>
                                        <span class=rating> <i class=fas fa-star></i></span>
                                    </div>
                                    <div class=restaurant-info>
                                        <h3>".$row["nom_resto"]."</h3>
                                        <div class=restaurant-meta>
                                            <span><i class=fas fa-clock></i> 09h00-17h00</span>
                                            <span><i class=fas fa-map-marker-alt></i></span>
                                        </div>
                                    </div>
                                </div>";
                                }
                            }else {
                                echo "";
                            }

                            mysqli_close($conn);
            ?>  
                <!-- Plus de cartes de restaurant... -->
            </div>
        </div>
    </section>

    <!-- How it Works Section -->
    <section id="how-it-works" class="how-it-works">
        <div class="container">
            <h2>Comment ça marche ?</h2>
            <div class="steps">
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-user-plus"></i>
                        </div>
                    <h3>1. Créez un compte</h3>
                    <p>Inscrivez-vous en tant qu'étudiant ou restaurateur en quelques secondes.</p>
                </div>
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>2. Explorez les menus</h3>
                    <p>Parcourez les offres des restaurants d'EYANG.</p>
                </div>
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3>3. Réservez</h3>
                    <p>Choisissez vos plats et réservez.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>EyangEats</h4>
                    <p>La plateforme de restauration officielle de l'IUSJ.</p>
                </div>
                <div class="footer-section">
                    <h4>Liens rapides</h4>
                    <ul>
                        <li><a href="#restaurants">Restaurants</a></li>
                        <li><a href="#how-it-works">Comment ça marche</a></li>
                        <li><a href="faq.html">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> contact@EyangEats.com</li>
                        <li><i class="fas fa-phone"></i> +237 697 697 215</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 EyangEats. Tous droits réservés.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="js.js"></script>
</body>
</html>