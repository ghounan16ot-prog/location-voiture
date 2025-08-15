<?php
// Connexion à la base (toujours au début)
$conn = new mysqli("localhost", "root", "", "locationvoiture");
if ($conn->connect_error) {
    die("Erreur connexion: " . $conn->connect_error);
}

// Requête SELECT pour afficher les voitures
$sql = "SELECT * FROM voiture";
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
        body { min-height: 100vh; }
        .sidebar { min-width: 200px; background: #343a40; color: #fff; }
        .sidebar a { color: #ccc; text-decoration: none; }
        .sidebar a:hover { color: #fff; }
        .content { padding: 20px; }
    </style>
</head>
<body>
<div class="d-flex">
    <nav class="sidebar d-flex flex-column p-3">
        <h4>Othmane Cars</h4>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item"><a href="../home.php" class="nav-link">Tableau de bord</a></li>
            <li><a href="gestionDeVoiture.php" class="nav-link">Gestion de voitures</a></li>
            <li><a href="#" class="nav-link">Réservations</a></li>
            <li><a href="#" class="nav-link">Utilisateurs</a></li>
            <li><a href="#" class="nav-link">Maintenance</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Gestion des voitures</h2>
            <a href="../create.php" class="btn btn-success">+ Ajouter une voiture</a>
        </div>

        <!-- Tableau des voitures -->
        <table class="table table-striped table-hover">
            <thead class="table-dark">
            <tr>
                <th>Marque</th>
                <th>Modèle</th>
                <th>Année</th>
                <th>Prix</th>
                <th>Statut</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['marque'] ?></td>
                        <td><?= $row['modele'] ?></td>
                        <td><?= $row['annee'] ?></td>
                        <td><?= $row['prix'] ?></td>
                        <td><?= $row['statut'] ?></td>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
