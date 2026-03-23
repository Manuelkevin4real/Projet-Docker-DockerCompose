<?php
	session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - EyangEats</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a6bff;
            --secondary-color:rgb(80, 44, 237);
            --dark-color: #2c3e50;
            --light-color: #f8f9fa;
            --light-gray: #e9ecef;
            --gray-color: #6c757d;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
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
            background-color: #f5f7fa;
            color: var(--dark-color);
            line-height: 1.6;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            height: 100vh;
            padding: 1.5rem 0;
            transition: var(--transition);
            z-index: 100;
        }

        .sidebar-header {
            padding: 0 1.5rem 1.5rem;
            border-bottom: 1px solid var(--light-gray);
            margin-bottom: 1rem;
        }

        .restaurant-info {
            display: flex;
            align-items: center;
            margin-top: 1rem;
        }

        .restaurant-avatar {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            background-color: var(--secondary-color);
            background-size: cover;
            background-position: center;
            margin-right: 0.8rem;
        }

        .restaurant-name {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.2rem;
        }

        .restaurant-status {
            font-size: 0.8rem;
            color: var(--success-color);
            display: flex;
            align-items: center;
        }

        .restaurant-status i {
            margin-right: 0.3rem;
            font-size: 0.6rem;
        }

        .nav-menu {
            padding: 0 1rem;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.8rem 1rem;
            border-radius: 6px;
            color: var(--dark-color);
            text-decoration: none;
            transition: var(--transition);
        }

        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 107, 107, 0.1);
            color: var(--secondary-color);
        }

        .nav-link i {
            margin-right: 0.8rem;
            width: 20px;
            text-align: center;
        }

        .nav-link.active i {
            color: var(--secondary-color);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 2rem;
            transition: var(--transition);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 600;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .notification-icon {
            Me, [14/04/2025 00:32]
position: relative;
            color: var(--gray-color);
            cursor: pointer;
        }

        .notification-badge {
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
            background-color: var(--secondary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            cursor: pointer;
        }

        /* Dashboard Cards */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .action-card {
            background: white;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            transition: var(--transition);
            cursor: pointer;
            text-align: center;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .action-card i {
            font-size: 2rem;
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }

        .action-card h3 {
            margin-bottom: 0.5rem;
        }

        .action-card p {
            color: var(--gray-color);
            font-size: 0.9rem;
        }

        /* Stats Overview */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--secondary-color);
        }

        .stat-label {
            color: var(--gray-color);
            font-size: 0.9rem;
        }

        /* Recent Reservations */
        .recent-reservations {
            background: white;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .view-all {
            color: var(--secondary-color);
            font-weight: 500;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .reservations-table {
            width: 100%;
            border-collapse: collapse;
        }

        .reservations-table th {
            text-align: left;
            padding: 0.8rem;
            font-weight: 500;
            color: var(--gray-color);
            font-size: 0.9rem;
            border-bottom: 1px solid var(--light-gray);
        }

        .reservations-table td {
            padding: 1rem 0.8rem;
            border-bottom: 1px solid var(--light-gray);
        }

        .reservations-table tr:last-child td {
            border-bottom: none;
        }

        .reservations-table tr:hover {
            background-color: rgba(255, 107, 107, 0.03);
        }

        .status {
            display: inline-block;
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-pending {


background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning-color);
        }

        .status-confirmed {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
        }

        /* Menu Items */
        .menu-items {
            background: white;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .menu-card {
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            overflow: hidden;
            transition: var(--transition);
        }

        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .menu-image {
            height: 150px;
            background-size: cover;
            background-position: center;
        }

        .menu-details {
            padding: 1rem;
        }

        .menu-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .menu-description {
            color: var(--gray-color);
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .menu-price {
            font-weight: 600;
            color: var(--secondary-color);
        }

        .menu-actions {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            background: none;
            border: none;
            color: var(--gray-color);
            cursor: pointer;
            transition: var(--transition);
        }

        .action-btn:hover {
            color: var(--secondary-color);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                overflow: hidden;
            }
            
            .sidebar-header, .restaurant-name, .restaurant-status, .nav-link span {
                display: none;
            }
            
            .nav-link {
                justify-content: center;
                padding: 1rem 0;
            }
            
            .nav-link i {
                margin-right: 0;
                font-size: 1.2rem;
            }
            
            .main-content {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .quick-actions {
                grid-template-columns: 1fr;
            }
            
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .user-menu {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>EyangEats</h2>
                <div class="restaurant-info">
                    <div class="restaurant-avatar" style="background-image: url('images/restaurant1.jpg');"></div>
                    <div>
                        <div class="restaurant-name">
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
				            $login = $_SESSION['flogin'];

				            $requete  = "SELECT nom_resto FROM restaurant WHERE nom_respo='$login'";
				            $result = $conn->query( $requete);
		
                            if (mysqli_num_rows($result) > 0) {
                                //Afficher tous les utilisateurs
                                while($row = $result->fetch_assoc()){
                                    echo "".$row["nom_resto"]."";
                                }
                            }else {
                                echo "";
                            }

                            mysqli_close($conn);
                        ?>
                        </div>
                        <div class="restaurant-status">
                            <i class="fas fa-circle"></i> Ouvert
                        </div>
                    </div>
                </div>
            </div>
            <nav class="nav-menu">
                <div class="nav-item">
                    <a href="dashresto.php" class="nav-link active">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Tableau de bord</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="liste.php" class="nav-link">
                        <i class="fas fa-calendar-check"></i>
                        <span>Réservations</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="resto_menu.php" class="nav-link">
                        <i class="fas fa-utensils"></i>
                        <span>Menus</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="menu.php" class="nav-link">
                        <i class="fas fa-plus-circle"></i>
                        <span>Ajouter un menu</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="deconnexion.php" class="nav-link">
                        <i class="fas fa-cog"></i>
                        <span>Déconnexion</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <h1 class="page-title">Tableau de Bord</h1>
                <div class="user-menu">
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

            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="menu.php" class="action-card">
                    <i class="fas fa-plus-circle"></i>
                    <h3>Ajouter un menu</h3>
                </a>
                <a href="liste.php" class="action-card">
                    <i class="fas fa-calendar-check"></i>
                    <h3>Voir les réservations</h3>
                </a>
                <a href="resto_menu.php" class="action-card">
                    <i class="fas fa-utensils"></i>
                    <h3>Gérer les menus</h3>
                </a>
        </main>
    </div>

    <script>
        document.querySelectorAll('.action-card').forEach(card => {
            card.addEventListener('click', (e) => {
                if (e.target.tagName !== 'A') {
                    window.location.href = card.getAttribute('href');
                }
            });
        });
    </script>
</body>
</html>

