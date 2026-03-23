<?php
	session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - EyangEats</title>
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
            --warning-color: #ffc107;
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

        .back-link {
            display: flex;
            align-items: center;
            color: var(--primary-color);
            font-weight: 500;
        }

        .back-link i {
            margin-right: 0.5rem;
        }

        /* Reservation Card */
        .reservation-card {
            background: white;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .restaurant-header {
            display: flex;
            padding: 1.5rem;
            border-bottom: 1px solid var(--light-gray);
            align-items: center;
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

        /* Order Summary */
        .order-summary {
            padding: 1.5rem;
        }

        .order-items {
            margin-bottom: 1.5rem;
        }

        .


order-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid var(--light-gray);
            align-items: center;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 500;
            margin-bottom: 0.3rem;
        }

        .item-description {
            color: var(--gray-color);
            font-size: 0.9rem;
        }

        .item-price {
            font-weight: 600;
            min-width: 80px;
            text-align: right;
        }

        .item-quantity {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0 1rem;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--light-gray);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .quantity-btn:hover {
            background: var(--primary-color);
            color: white;
        }

        .quantity-value {
            min-width: 20px;
            text-align: center;
        }

        .order-total {
            display: flex;
            justify-content: space-between;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 1rem 0;
            border-top: 1px solid var(--light-gray);
            margin-top: 1rem;
        }

        /* Reservation Form */
        .reservation-form {
            background: white;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-group input, 
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid var(--light-gray);
            border-radius: 6px;
            font-family: inherit;
            transition: var(--transition);
        }

        .form-group input:focus, 
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 107, 255, 0.2);
        }

        .form-row {
            display: flex;
            gap: 1rem;
        }

        .form-row .form-group {
            flex: 1;
        }

        .payment-methods {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .payment-method {
            flex: 1;
            text-align: center;
        }

        .payment-method input {
            display: none;
        }

        .payment-method label {
            display: block;
            padding: 1rem;
            border: 1px solid var(--light-gray);
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition);
        }

        .payment-method input:checked + label {
            border-color: var(--primary-color);
            background-color: rgba(74, 107, 255, 0.05);
        }

        .payment-icon {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            border: none;
            font-size: 1rem;
            flex: 1;
        }

        .btn-primary {

background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: #3a56d4;
            transform: translateY(-2px);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline:hover {
            background-color: rgba(74, 107, 255, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .payment-methods {
                flex-direction: column;
            }
            
            .restaurant-header {
                flex-direction: column;
                text-align: center;
            }
            
            .restaurant-image {
                margin-right: 0;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container header-container">
            <a href="index.html" class="logo">EyangEats</a>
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
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <a href="resto.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Retour au menu
                </a>
            </div>

            <!-- Reservation Card -->
            <div class="reservation-card">
                <div class="restaurant-header">
                    <div class="restaurant-image" style="background-image: url('logo.jpg');"></div>
                    <div class="restaurant-info">
                        <center><h1 class="page-title">Réservation prise en compte</h1></center>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
<script>
    const socket = io("http://localhost:3000");

    function commander(nomClient, commande) {
        socket.emit("commande_client", {
        nom: nomClient,
        commande: commande
        });
    }

    // Exemple : déclenché quand le client clique
    document.getElementById("btnCommander").onclick = () => {
        commander("Alice", "Brochettes + Jus");
    };
</script>
</body>
</html>