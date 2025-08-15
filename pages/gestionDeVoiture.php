<?php
// Connexion à la base (toujours au début)
$conn = new mysqli("localhost", "root", "", "voitures");
if ($conn->connect_error) {
    die("Erreur connexion: " . $conn->connect_error);
}

// Requête SELECT pour afficher les voitures
$sql = "SELECT * FROM cars";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin – Location de voiture</title>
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
            background-color: #003366;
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
        .card {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: none;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- Barre de navigation -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Othmane Cars - Admin</a>
    </div>
</nav>

<div class="d-flex">
    <!-- Menu latéral -->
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

    <div class="col-md-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Gestion des voitures</h2>
            <a href="create.php" class="btn btn-success">+ Ajouter une voiture</a>
        </div>
        <table class="table table-striped table-hover">
            <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Matricule</th>
                <th>Marque</th>
                <th>Modèle</th>
                <th>Année</th>
                <th>Prix</th>
                <th>Statut</th>
                <th class="text-center">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if (!empty($row['image'])): ?>
                                <img src="images/<?= htmlspecialchars($row['image']) ?>" width="120">
                            <?php else: ?>
                                <span class="text-muted">Pas d'image</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['matricule'] ?></td>
                        <td><?= $row['marque'] ?></td>
                        <td><?= $row['modele'] ?></td>
                        <td><?= $row['annee'] ?></td>
                        <td><?= $row['prix'] ?></td>
                        <td><?= $row['statut'] ?></td>
                        <td class="text-center">
                            <a href="edite.php?matricule=<?= urlencode($row['matricule']) ?>" class="btn btn-sm btn-primary">Modifier</a>
                            <a href="delete.php?matricule=<?= urlencode($row['matricule']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette voiture ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">Aucune voiture trouvée.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
