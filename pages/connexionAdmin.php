
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>othmane cars</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                margin: 0;
                padding: 0;
                background: url('https://images.unsplash.com/photo-1606925797303-33c70d8537fc?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed;
                background-size: cover;
                font-family: Arial, sans-serif;
            }
            .login-container {
                max-width: 400px;
                margin: 100px auto;
                padding: 30px;
                background-color: rgba(255, 255, 255, 0.9);
                border-radius: 10px;
                box-shadow: 0 0 15px rgba(0,0,0,0.3);
            }
            .form-title {
                text-align: center;
                margin-bottom: 20px;
                font-weight: bold;
                color:#333;
            }
        </style>
    </head>
    <body>
    <div class="login-container">
        <h3 class="form-title">Connexion</h3>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Entrez votre email">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Entrez votre mot de passe">
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Se connecter</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $mdp = $_POST["password"];

    if ($email === "othmane@gmail.com" && $mdp === "admin1234") {
        header("Location: home.php");
        exit();
    } else {
        echo "<p style='color: red; text-align: center;'>E-mail ou mot de passe incorrect.</p>";
    }
}
?>