<?php
	session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Réservations - EyangEats</title>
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
            background-color: var(--light-color);
            color: var(--dark-color);
            line-height: 1.6;
        }

        .container {
            max-width: 1400px;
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

        .restaurant-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            box-shadow: var(--box-shadow);
        }

        .restaurant-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            background-size: cover;
            background-position: center;
        }

        .restaurant-name {
            font-size: 1.2rem;
            font-weight: 600;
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

Me, [13/04/2025 19:42]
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

        

        .btn-primary{
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: #3a56d4;
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline:hover {
            background-color: rgba(74, 107, 255, 0.1);
        }

        .bout {
            color: white;
            text-decoration: none;
        }

        /* Reservations Table */
        .reservations-table {
            width: 100%;
            background: white;
            border-radius: 8px;
            box-shadow: var(--box-shadow);
            overflow: hidden;
            border-collapse: collapse;
        }

        .reservations-table th,
        .reservations-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }

        .reservations-table th {
            background-color: var(--light-color);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            color: var(--gray-color);
        }

        .reservations-table tr:last-child td {
            border-bottom: none;
        }

        .reservations-table tr:hover {
            background-color: rgba(41, 58, 244, 0.03);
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

        .status-canceled {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger-color);
        }

        .status-completed {
            background-color: rgba(108, 117, 125, 0.1);
            color: var(--gray-color);
        }

        .action-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--primary-color);
            margin-right: 0.5rem;
            transition: var(--transition);
        }

        .action-btn:hover {
            opacity: 1;
        }

        .action-btn.delete {
            color: var(--danger-color);
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
            gap: 0.5rem;
        }

        .page-btn {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--light-gray);
            background: white;
            cursor: pointer;
            transition: var(--transition);
        }

        .page-btn.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .page-btn:hover:not(.active) {
            background-color: var(--light-color);
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            text-align: center;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.

Me, [13/04/2025 19:42]
5rem;
            color: var(--primary-color);
        }

        .stat-label {
            color: var(--gray-color);
            font-size: 0.9rem;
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
        @media (max-width: 992px) {
            .reservations-table {
                display: block;
                overflow-x: auto;
            }
        }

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
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container header-container">
            <a href="dashboard.html" class="logo">EyangEats</a>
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
                
                <h1 class="page-title">Gestion des Menus</h1>
                <a href="dashresto.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
               
            </div>

            <div class="restaurant-info">
                <div class="restaurant-image" style="background-image: url('images/restaurant1.jpg');"></div>
                <div>
                    <div class="restaurant-name"><?php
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
                                    echo "Restaurant ".$row["nom_resto"]."";
                                }
                            }else {
                                echo "";
                            }

                            mysqli_close($conn);
            ?></div>
                    <div class="restaurant-meta"><?php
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

				            $requete  = "SELECT emplacement FROM Restaurant WHERE nom_respo='$login'";
				            $result = $conn->query( $requete);
		
                            if (mysqli_num_rows($result) > 0) {
                                //Afficher tous les utilisateurs
                                while($row = $result->fetch_assoc()){
                                    echo "Emplacement : ".$row["emplacement"]."";
                                }
                            }else {
                                echo "";
                            }

                            mysqli_close($conn);
            ?></div>
                </div>
            </div>

            <!-- Filters -->
            <div class="filters">
                
                
                <div class="filter-actions">
                    <button class="btn btn-primary">
                        <a href="menu.php" class="bout">  Ajouter un menu</a>
                    </button>

                    <button class="btn btn-primary">
                        <a href="modif_menu.php" class="bout"> Modifier un menu</a>
                    </button>

                    <button class="btn btn-primary">
                        <a href="supp_menu.php" class="bout"> Supprimer un menu</a>
                    </button>
                </div>
            </div>

            <!-- Reservations Table -->
            <div class="table-responsive">
                <table class="reservations-table">
                    <thead>
                        <tr>
                            <th>CODE</th>
                            <th>REPAS</th>
                            <th>BOISSON</th>
                            <th>PRIX</th>
                        </tr>
                    </thead>
                    <tbody>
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

				            /*$requete  = "SELECT code_repas, nom_etd, date_reserv, heure_reserv, mode FROM reserver ";*/
                            $requete  = "SELECT code_repas, repas, boisson, prix FROM menu WHERE nom_resto='$resto'";
				            $result = $conn->query( $requete);

                            if (mysqli_num_rows($result) > 0) {
                                //Afficher tous les utilisateurs
                                while($row = $result->fetch_assoc()){
                                    echo "<tr> <td>#".$row["code_repas"]."</td>
                                    <td>".$row["repas"]."</td>
                                    <td>".$row["boisson"]."</td>
                                    <td>".$row["prix"]."</td> </tr>";
                                }
                            }else {
                                echo "";
                            }

                            mysqli_close($conn);
            ?>
                        
                       
                        <!-- Plus de réservations... -->
                    </tbody>
                </table>
            </div>

        </div>
    </main>

    <script>
        // Filtrage des réservations
        const statusFilter = document.getElementById('status-filter');
        const dateFilter = document.getElementById('date-filter');
        const searchFilter = document.getElementById('search-filter');
        const filterBtn = document.querySelector('.btn-outline');
        const refreshBtn = document.querySelector('.btn-primary');
        const rows = document.querySelectorAll('.reservations-table tbody tr');
        
        // Définir la date par défaut (aujourd'hui)
        const today = new Date().toISOString().split('T')[0];
        dateFilter.value = today;
        
        function filterReservations() {
            const statusValue = statusFilter.value;
            const dateValue = dateFilter.value;
            const searchValue = searchFilter.value.toLowerCase();
            
            rows.forEach(row => {
                const status = row.querySelector('.status').className;
                const date = row.cells[3].textContent.split(' - ')[0];
                const formattedDate = formatDateForComparison(date);
                const rowText = row.textContent.toLowerCase();
                
                const statusMatch = !statusValue || status.includes(statusValue);
                const dateMatch = !dateValue || formattedDate === dateValue;
                const searchMatch = !searchValue || rowText.includes(searchValue);
                
                if (statusMatch && dateMatch && searchMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
        
        function formatDateForComparison(dateString) {
            const [day, month, year] = dateString.split('/');
            return ${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')};
        }
        
        filterBtn.addEventListener('click', filterReservations);
        refreshBtn.addEventListener('click', () => {
            statusFilter.value = '';
            dateFilter.value = today;
            searchFilter.value = '';
            filterReservations();
        });
        
        // Gestion des actions
        const actionButtons = document.querySelectorAll('.action-btn');
        
        actionButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const action = e.currentTarget.title;
                const reservationId = e.currentTarget.closest('tr').cells[0].textContent;
                
                // Ici vous ajouteriez la logique pour chaque action
                alert(`Action: ${action} sur la réservation ${reservationId}`);
                
                // Exemple: confirmation d'une réservation
                if (action === 'Confirmer') {
                    const statusCell = e.currentTarget.closest('tr').cells[6];
                    statusCell.innerHTML = '<span class="status status-confirmed">Confirmé</span>';
                }
            });
        });
    </script>
</body>
</html>