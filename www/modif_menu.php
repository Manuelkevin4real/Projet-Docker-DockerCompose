<?php
	session_start();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Menu - EyangEats</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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

        $requete  = "SELECT nom_respo FROM responsable WHERE login='$login'";
        $result = $conn->query( $requete);

        if (mysqli_num_rows($result) > 0) {
            //Afficher tous les utilisateurs
            while($row = $result->fetch_assoc()){
                $_SESSION['nom_respo'] = $row["nom_respo"];
            }
        }
        mysqli_close($conn);
    ?>
    <style>
        :root {
            --primary-color: #4a6bff;
            --secondary-color:rgb(5, 65, 203);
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
            color: var(--secondary-color);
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
            background-color: var(--secondary-color);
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
            color: var(--secondary-color);
            font-weight: 500;
        }

        .back-link i {
            margin-right: 0.5rem;
        }

        /* Menu Form */
        .menu-form-container {
            background: white;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--dark-color);
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 0.5rem;
            color: var(--secondary-color);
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
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid var(--light-gray);
            border-radius: 6px;
            font-family: inherit;
            transition: var(--transition);
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--secondary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(29, 136, 244, 0.2);
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-row {
            display: flex;
            gap: 1rem;
        }

        .form-row .form-group {
            flex: 1;
        }

        .image-upload {
            border: 2px dashed var(--light-gray);
            border-radius: 6px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .image-upload:hover {
            border-color: var(--secondary-color);
        }

        .image-upload input {
            display: none;
        }

        .image-upload-icon {
            font-size: 2rem;
            color: var(--gray-color);
            margin-bottom: 0.5rem;
        }

        .image-preview {
            max-width: 200px;
            max-height: 200px;
            margin-top: 1rem;
            display: none;
            border-radius: 6px;
        }

        .drink-options {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .drink-option {
            display: flex;
            align-items: center;
            background: var(--light-color);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .drink-option input {
            margin-right: 0.5rem;
        }

        .add-drink-btn {
            display: inline-flex;
            align-items: center;
            background: none;
            border: none;
            color: var(--secondary-color);
            font-weight: 500;
            cursor: pointer;
            margin-top: 0.5rem;
        }

        .add-drink-btn i {
            margin-right: 0.3rem;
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
            background-color: var(--secondary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color:rgb(52, 160, 242);
            transform: translateY(-2px);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--secondary-color);
            color: var(--secondary-color);
        }

        .btn-outline:hover {
            background-color: rgba(36, 167, 248, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .menu-form-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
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
        $respo = $_SESSION['nom_respo'];

        $requete  = "SELECT nom_resto FROM Restaurant WHERE nom_respo='$respo'";
        $result = $conn->query( $requete);

        if (mysqli_num_rows($result) > 0) {
            //Afficher tous les utilisateurs
            while($row = $result->fetch_assoc()){
                $_SESSION['nom_resto'] = $row["nom_resto"];
            }
        }
        mysqli_close($conn);
    ?>
    <!-- Header -->
    <header class="header">
        <div class="container header-container">
            <a href="restaurant-dashboard.html" class="logo">EyangEats</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Modifier un Menu</h1>
                <a href="resto_menu.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
            <div class="menu-form-container">
                <form id="menuForm" method="post" action="modification.php">
                    <!-- Section 1: Informations de base -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="fas fa-info-circle"></i> Informations du menu
                        </h3>
                        
                        <div class="form-group">
                            <label for="menu-name">Choisir le menu*</label>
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

                        $sqli = mysqli_query($conn,"SELECT nom_resto FROM Restaurant WHERE nom_respo='$login'");
                        $tab = mysqli_fetch_assoc($sqli);
                        $resto = $tab["nom_resto"];

                        $requete  = "SELECT code_repas, repas, boisson, prix FROM menu WHERE nom_resto='$resto'";
                        $result = $conn->query( $requete);
                    
                        if (mysqli_num_rows($result) > 0) {
                        //Afficher tous les utilisateurs
                        echo "
                            <select id=pickup-time name=nom required>";
                        while($row = $result->fetch_assoc())
                        {
                            echo "   
                                <option value=".$row["code_repas"].">".$row["repas"]." </option>
                        ";
                    }
                        echo "</select>";
                        }else {
                        echo "";
                        }

                        mysqli_close($conn);
                    ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="menu-description">Nouvelle description du repas*</label>
                            <textarea id="menu-description" name="descrip" placeholder="Décrivez les ingrédients, complements,..." required></textarea>
                        </div>
                        <h3 class="section-title">
                            <i class="fas fa-wine-glass-alt"></i> Boissons incluses
                        </h3>
                        <div class="form-group">
                            <label for="menu-category">Nouvelle boisson*</label>
                            <input type="text" id="menu-name" name="boisson" placeholder="Ex: Coca, sprite, eau..." required>
                        </div>
                    </div>
                   
                    <!-- Section 3: Boissons et prix -->
                    <div class="form-section">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="menu-price">Nouveau prix (FCFA)*</label>
                                <input type="number" id="menu-price" name="prix" min="0" step="50" placeholder="Ex: 500" required>
                            </div>
                    
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <a href="resto_menu.php"><button type="button" class="btn btn-outline" >Annuler</button></a>
                        <button type="submit" class="btn btn-primary">Valider le menu</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>