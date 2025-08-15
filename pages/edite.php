<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "voitures");
if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}

// Récupérer la voiture à modifier
if (isset($_GET['matricule'])) {
    $matricule = $_GET['matricule'];
    $sql = "SELECT * FROM cars WHERE matricule = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matricule);
    $stmt->execute();
    $result = $stmt->get_result();
    $voiture = $result->fetch_assoc();
}

// Enregistrer les modifications
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marque = $_POST['marque'];
    $modele = $_POST['modele'];
    $annee = $_POST['annee'];
    $prix = $_POST['prix'];
    $statut = $_POST['statut'];

    $sql_update = "UPDATE cars SET marque=?, modele=?, annee=?, prix=?, statut=? WHERE matricule=?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("sssdss", $marque, $modele, $annee, $prix, $statut, $matricule);

    if ($stmt->execute()) {
        header("Location:gestionDeVoiture.php");
        exit();
    } else {
        echo "Erreur lors de la mise à jour.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une voiture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Modifier la voiture : <?= htmlspecialchars($voiture['matricule']) ?></h2>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Marque</label>
            <input type="text" name="marque" class="form-control" value="<?= htmlspecialchars($voiture['marque']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Modèle</label>
            <input type="text" name="modele" class="form-control" value="<?= htmlspecialchars($voiture['modele']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Année</label>
            <input type="text" name="annee" class="form-control" value="<?= htmlspecialchars($voiture['annee']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Prix</label>
            <input type="number" step="0.01" name="prix" class="form-control" value="<?= htmlspecialchars($voiture['prix']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-select" required>
                <option value="disponible" <?= $voiture['statut'] == 'disponible' ? 'selected' : '' ?>>Disponible</option>
                <option value="indisponible" <?= $voiture['statut'] == 'indisponible' ? 'selected' : '' ?>>Indisponible</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="gestionDeVoiture.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
