<?php
if (isset($_POST["gestion"])) {
    header("Location: gestionClient.php");
    exit();
}

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "voitures");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupération des clients
$sql = "SELECT * FROM clients";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin – Location de voiture</title>
    <!-- Bootstrap CSS -->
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
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Othmane Cars - Admin</a>
    </div>
</nav>
<div class="d-flex">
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
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Gestion client</h2>
            <a href="createClient.php" class="btn btn-success">+ Ajouter un client</a>
        </div>
        <!-- Tableau des voitures -->
        <table class="table table-striped table-hover">
            <thead class="table-dark">
            <tr>
                <th>CIN</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Email</th>

                <th style="text-align: center">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>

                        <td><?= $row['cin'] ?></td>
                        <td><?= $row['nom'] ?></td>
                        <td><?= $row['prenom'] ?></td>
                        <td><?= $row['telephone'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td style="text-align: center">
                              <a href="editeClient.php?cin<?= urlencode($row['cin']) ?>" class="btn btn-sm btn-primary">Modifier</a>
                            <a href="deleteClient.php?cin=<?= urlencode($row['cin']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer ce client ?');">Supprimer</a>
                        </td>
                    </tr>

                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Aucune donnée disponible.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>