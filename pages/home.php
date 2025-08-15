<?php
// Connexion à la base (toujours au début)
$conn = new mysqli("localhost", "root", "", "voitures");
if ($conn->connect_error) {
    die("Erreur connexion: " . $conn->connect_error);
}

// Requête SELECT pour afficher les voitures
$sql_cars = "SELECT * FROM cars WHERE statut = 'disponible'";
$cars = $conn->query($sql_cars);
$sql_clients = "SELECT * FROM clients ";
$clients = $conn->query($sql_clients);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Othmane Cars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            color: #333;
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar {
            background-color: #003366;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar .navbar-brand {
            color: #ffffff;
            font-weight: bold;
        }
        .sidebar {
            height: 100vh;
            background-color:#003366;
            color: #ffffff;
            padding: 25px;
        }
        .sidebar h3 {
            margin-bottom: 30px;
        }
        .sidebar a {
            color: #ffffff;
            text-decoration: none;
            display: block;
            margin-bottom: 15px;
            font-weight: 500;
        }
        .sidebar a:hover {
            text-decoration: underline;
        }
        .content {
            padding: 30px;
            background-color: #f9f9f9;
            min-height: 100vh;
        }
        .card {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: none;
            color: #fff;
        }
        .card-voitures {
            background-color: #1e88e5;
        }
        .card-reservations {
            background-color: #43a047;
        }
        .card-clients {
            background-color: #f4511e;
        }
    </style>
</head>
<body>
<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Othmane Cars - Admin</a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h3>Menu</h3>
            <a href="home.php">Tableau de bord</a>
            <a href="gestionDeVoiture.php">Gestion Voitures</a>
            <a href="gestionClient.php">Gestion Clients</a>
            <a href="#">Réservations</a>
            <a href="#">Utilisateurs</a>
            <a href="#">Paramètres</a>
            <a href="#">Déconnexion</a>
        </div>

        <div class="col-md-10 content">
            <h2>Bienvenue, Admin</h2>
            <p>Voici un aperçu des statistiques de votre agence de location.</p>

            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card p-3 card-voitures">
                        <h5>Voitures disponibles</h5>
                        <p class="display-6"> <?php echo $cars->num_rows; ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-3 card-reservations">
                        <h5>Réservations actives</h5>
                        <p class="display-6">14</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-3 card-clients">
                        <h5>Clients enregistrés</h5>
                        <p class="display-6"> <?php echo $clients->num_rows; ?></p>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <h4>Dernières réservations</h4>
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Client</th>
                        <th>Voiture</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>Sami B.</td>
                        <td>Peugeot 208</td>
                        <td>2025-08-01</td>
                        <td><span class="badge bg-success">Confirmée</span></td>
                    </tr>
                    <tr>
                        <td>ahmed G.</td>
                        <td>Dacia Logan</td>
                        <td>2025-08-03</td>
                        <td><span class="badge bg-warning">En attente</span></td>
                    </tr>
                    <tr>
                        <td>youness M.</td>
                        <td>Renault Clio</td>
                        <td>2025-08-05</td>
                        <td><span class="badge bg-danger">Annulée</span></td>
                    </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
</body>
</html>