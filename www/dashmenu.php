<?php
	session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menus Disponibles - EyangEats</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a6bff;
            --secondary-color: #ff6b6b;
            --dark-color: #2c3e50;
            --light-color: #f8f9fa;
            --light-gray: #e9ecef;
            --gray-color: #6c757d;
            --success-color: #28a745;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-color);
            color: var(--dark-color);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        .header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            padding: 1rem 0;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .cart-icon {
            position: relative;
            color: var(--dark-color);
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--secondary-color);
            color: white;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            cursor: pointer;
        }

        /* Main Content */
        .main-content {
            padding: 6rem 0 2rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            color: var(--dark-color);
        }

        .view-cart-btn {
            display: flex;
            align-items: center;
            background-color: var(--primary-color);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
        }

        .view-cart-btn:hover {
            background-color: #3a56d4;
            transform: translateY(-2px);
        }

        .view-cart-btn i {
            margin-right: 0.5rem;
        }

        /* Filters */
        .filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .filter-group select,
        .filter-group input {
            width: 100%;
            padding: 0.6rem 1rem;
            border: 1px solid var(--light-gray);
            border-radius: 6px;
            font-family: inherit;
        }

        .filter-actions {
            display: flex;
            gap: 1rem;
            align-self: flex-end;
        }

        .btn {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-weight: 500;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            border: none;
            font-size: 0.9rem;
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        /* Restaurants List */
        .restaurants-list {
            margin-bottom: 2rem;
        }

        .restaurant-card {
            background: white;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .restaurant-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .restaurant-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            background-size: cover;
            background-position: center;
            margin-right: 1.5rem;
        }

        .restaurant-info h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .restaurant-meta {
            display: flex;
            gap: 1rem;
            color: var(--gray-color);
            font-size: 0.9rem;
        }

        .restaurant-meta i {
            color: var(--primary-color);
            margin-right: 0.3rem;
        }

        .rating {
            display: flex;
            align-items: center;
            background-color: rgba(74, 107, 255, 0.1);
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .rating i {
            color: var(--warning-color);
            margin-right: 0.3rem;
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .menu-card {
            background: white;
            border-radius: 8px;
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .menu-image {
            height: 180px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .menu-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: var(--secondary-color);
            color: white;
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .menu-details {
            padding: 1.5rem;
        }

        .menu-title {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .menu-description {
            color: var(--gray-color);
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .menu-price {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .add-to-cart {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 0.5rem 1rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
        }

        .add-to-cart:hover {
            background-color: #3a56d4;
        }

        .add-to-cart i {
            margin-right: 0.3rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 0;
            background: white;
            border-radius: 8px;
            box-shadow: var(--box-shadow);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--light-gray);
            margin-bottom: 1rem;
        }

        .empty-state p {
            color: var(--gray-color);
            max-width: 500px;
            margin: 0 auto 1.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .filters {
                flex-direction: column;
                gap: 1rem;
            }
            
            .filter-group {
                min-width: 100%;
            }
            
            .filter-actions {
                align-self: stretch;
            }
            
            .btn {
                flex: 1;
            }
            
            .restaurant-header {
                flex-direction: column;
                text-align: center;
            }
            
            .restaurant-image {
                margin-right: 0;
                margin-bottom: 1rem;
            }
            
            .restaurant-meta {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container header-container">
            <a href="index.php" class="logo">EyangEats</a>
            <div class="user-menu">
                <a href="cart.html" class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-badge">2</span>
                </a>
                <div class="user-avatar"><?php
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
				            $login = $_SESSION['flogin'];

                            $deux = substr($login,0,2);
                            $maj = strtoupper($deux);
                            echo "".$maj."";

                            mysqli_close($conn);
            ?></div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Menus Disponibles</h1>
                <a href="cart.html" class="view-cart-btn">
                    <i class="fas fa-shopping-cart"></i> Voir mon panier
                </a>
            </div>

            <!-- Filters -->
            <div class="filters">
                    <button class="btn btn-primary">
                        <i class="fas fa-sync-alt"></i> Actualiser
                    </button>
                </div>
            </div>

            <!-- Restaurants List -->
            <div class="restaurants-list">
            <?php
                $servername = "localhost";
                $username = "root";

                $conn = mysqli_connect($servername, $username, $password);
                mysqli_select_db($conn, "isipro");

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
                while($row = $result->fetch_assoc()){
                    echo "
                        <div class=restaurant-card>
                        <div class=restaurant-header>
                            <div class=restaurant-image style=background-image: url('images/restaurant1.jpg');></div>
                            <div class=restaurant-info>
                                <h2>".$row["nom_resto"]."</h2>
                                <div class=restaurant-meta>
                                    <span><i class=fas fa-map-marker-alt></i> Bâtiment A</span>
                                    <span><i class=fas fa-clock></i> Ouvert jusqu'à 15h</span>
                                </div>
                            </div>
                        </div>
                        <div class=menu-grid>
                            <div class=menu-card>
                                <div class=menu-image style=background-image: url('images/menu2.jpg');></div>
                                <div class=menu-details>
                                    <h3 class=menu-title>".$row["repas"]."</h3>
                                    <p class=menu-description>".$row["descrip"]."</p>
                                    <div class=menu-footer>
                                        <span class=menu-price>".$row["prix"]."</span>
                                        <button class=add-to-cart>
                                            <i class=fas fa-plus></i> Ajouter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>";
                }
                }else {
                    echo "";
                }
                mysqli_close($conn);
            ?>
                <!-- Plus de restaurants... -->
            </div>
        </div>
    </main>

    <script>
        // Filtrage des menus
        const locationFilter = document.getElementById('location-filter');
        const categoryFilter = document.getElementById('category-filter');
        const priceFilter = document.getElementById('price-filter');
        const filterBtn = document.querySelector('.btn-outline');
        const refreshBtn = document.querySelector('.btn-primary');
        
        filterBtn.addEventListener('click', () => {
            const locationValue = locationFilter.value;
            const categoryValue = categoryFilter.value;
            const priceValue = priceFilter.value;
            
            // Ici vous implémenteriez la logique de filtrage
            console.log('Filtres appliqués:', {
                location: locationValue,
                category: categoryValue,
                price: priceValue
            });
            
            alert('Filtres appliqués avec succès!');
        });
        
        refreshBtn.addEventListener('click', () => {
            locationFilter.value = '';
            categoryFilter.value = '';
            priceFilter.value = '';
            alert('Filtres réinitialisés!');
        });
        
        // Ajout au panier
        const addToCartBtns = document.querySelectorAll('.add-to-cart');
        
        addToCartBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const menuCard = btn.closest('.menu-card');
                const menuName = menuCard.querySelector('.menu-title').textContent;
                const menuPrice = menuCard.querySelector('.menu-price').textContent;
                
                // Ici vous ajouteriez la logique pour ajouter au panier
                console.log('Ajout au panier:', menuName, menuPrice);
                
                // Mise à jour du badge du panier
                const cartBadge = document.querySelector('.cart-badge');
                const currentCount = parseInt(cartBadge.textContent);
                cartBadge.textContent = currentCount + 1;
                
                // Feedback visuel
                btn.innerHTML = '<i class="fas fa-check"></i> Ajouté';
                btn.style.backgroundColor = 'var(--success-color)';
                
                setTimeout(() => {
                    btn.innerHTML = '<i class="fas fa-plus"></i> Ajouter';
                    btn.style.backgroundColor = 'var(--primary-color)';
                }, 2000);
            });
        });
    </script>
</body>
</html>