<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - EyangEats</title>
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

        .auth-container {
            display: flex;
            min-height: 100vh;
        }

        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color), #6a5acd);
            color: white;
            padding: 3rem;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
        }

        .auth-left-content {
            max-width: 500px;
        }

        .auth-left h1 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .auth-left p {
            margin-bottom: 2rem;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .auth-left img {
            max-width: 80%;
            margin: 2rem 0;
        }

        .auth-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .auth-card {
            background: white;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            width: 100%;
            max-width: 500px;
            padding: 2.5rem;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-header h2 {
            font-size: 2rem;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        .auth-header p {
            color: var(--gray-color);
        }

        .role-selector {
            display: flex;
            margin: 1.5rem 0;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid var(--light-gray);
        }

        .role-btn {
            flex: 1;
            padding: 0.8rem;
            background-color: white;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            text-align: center;
        }

        .role-btn.active {
            background-color: var(--primary-color);
            color: white;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark-color);
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid var(--light-gray);
            border-radius: 6px;
            font-family: inherit;
            transition: var(--transition);
            font-size: 1rem;
        }

        .form-group input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 107, 255, 0.2);
        }

        .form-row {display: flex;
            gap: 1rem;
        }

        .form-row .form-group {
            flex: 1;
        }

        .password-strength {
            height: 4px;
            background: var(--light-gray);
            border-radius: 2px;
            margin-top: 0.5rem;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            background: var(--danger-color);
            transition: var(--transition);
        }

        .form-footer {
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .terms-checkbox {
            display: flex;
            align-items: center;
        }

        .terms-checkbox input {
            margin-right: 0.5rem;
        }

        .terms-checkbox label {
            font-size: 0.9rem;
            color: var(--gray-color);
        }

        .terms-checkbox a {
            color: var(--primary-color);
            text-decoration: none;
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
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #3a56d4;
            transform: translateY(-2px);
        }

        .auth-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--light-gray);
            color: var(--gray-color);
        }

        .auth-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .restaurant-fields {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (min-width: 992px) {
            .auth-left {
                display: flex;
            }
        }

        @media (max-width: 576px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .auth-card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-left-content">
                <h1>Rejoignez EyangEats</h1>
                <p>La plateforme de restauration préférée des étudiants et des restaurateurs universitaires.</p>
                <img src="livraison2.jpg" alt="Livraison de nourriture">
                <p>Déjà membre ? <a href="login.php" style="color: white; text-decoration: underline;">Connectez-vous ici</a></p>
            </div>
        </div>
        
        <div class="auth-right">
            <div class="auth-card">
                <div class="auth-header">
                    <h2>Créer un compte</h2>
                    <p>Commencez votre expérience EyangEats</p>
                </div>
                
                <div class="role-selector">
                    <button type="button" class="role-btn active" data-role="student">Étudiant</button>
                    <button type="button" class="role-btn" data-role="restaurant">Restaurateur</button>
                </div>
                
                <form id="registerForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">Prénom</label>
                            <input type="text" id="firstName" required>
                        </div>
                        <div class="form-group">
                        <label for="lastName">Nom</label>
                            <input type="text" id="lastName" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email </label>
                        <input type="email" id="email" placeholder="prenom.nom@iusj.edu" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" required>
                        <div class="password-strength">
                            <div class="strength-bar" id="strengthBar"></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">Confirmer le mot de passe</label>
                        <input type="password" id="confirmPassword" required>
                    </div>
                    
                    <!-- Champs supplémentaires pour les restaurateurs -->
                    <div class="restaurant-fields" id="restaurantFields">
                        <div class="form-group">
                            <label for="restaurantName">Nom du restaurant</label>
                            <input type="text" id="restaurantName">
                        </div>
                        
                        <div class="form-group">
                            <label for="location">Emplacement à EYANG</label>
                            <input type="text" id="location" placeholder="Bâtiment, étage, etc.">
                        </div>
                    </div>
                    
                    <div class="form-footer">
                        <div class="terms-checkbox">
                            <input type="checkbox" id="terms" required>
                            <label for="terms">J'accepte les <a href="terms.html">conditions d'utilisation</a></label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">S'inscrire</button>
                </form>
                
                <div class="auth-footer">
                    <p>Vous avez déjà un compte ? <a href="login.php">Se connecter</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sélection du rôle
        const roleBtns = document.querySelectorAll('.role-btn');
        const restaurantFields = document.getElementById('restaurantFields');
        
        roleBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                roleBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                if (btn.dataset.role === 'restaurant') {
                    restaurantFields.style.display = 'block';
                } else {
                    restaurantFields.style.display = 'none';
                }
            });
        });
        
        // Vérification de la force du mot de passe
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strengthBar');
        
        passwordInput.addEventListener('input', () => {
            const password = passwordInput.value;
            let strength = 0;
            
            // Longueur minimale
            if (password.length >= 8) strength += 1;
            
            // Contient des lettres minuscules et majuscules
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 1;
            
            // Contient des chiffres
            if (/\d/.test(password)) strength += 1;
            
            // Contient des caractères spéciaux
            if (/[^a-zA-Z0-9]/.test(password)) strength += 1;
            
            // Mise à jour de la barre de force
            switch(strength) {
                case 0:
                case 1:
                    strengthBar.style.width = '25%';
                    strengthBar.style.background = 'var(--danger-color)';
                    break;
                case 2:
                    strengthBar.style.width = '50%';
                    strengthBar.style.background = 'var(--warning-color)';
                    break;
                case 3:
                    strengthBar.style.width = '75%';
                    strengthBar.style.background = 'var(--primary-color)';
                    break;
                case 4:
                    strengthBar.style.width = '100%';
                    strengthBar.style.background = 'var(--success-color)';
                    break;
            }
        });
        
        // Validation du formulaire
        const registerForm = document.getElementById('registerForm');
        
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // Ici vous ajouteriez la logique de soumission du formulaire
            alert('Formulaire soumis avec succès!');
            // window.location.href = 'verification.html';
        });
    </script>
</body>
</html>