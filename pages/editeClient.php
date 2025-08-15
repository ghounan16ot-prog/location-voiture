<?php
$conn = new mysqli("localhost", "root", "", "voitures");
if ($conn->connect_error) {
    die("Erreur connexion: " . $conn->connect_error);
}

$clients = [];
$cin = "";

// Si un CIN est passé en URL → récupérer les infos
if (isset($_GET['cin'])) {
    $cin = $_GET['cin'];
    $sql = "SELECT * FROM clients WHERE cin = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $cin);
    $stmt->execute();
    $result = $stmt->get_result();
    $clients = $result->fetch_assoc();

    if (!$clients) {
        die("<div class='alert alert-danger'>Aucun client trouvé pour ce CIN.</div>");
    }
}

// Si on soumet le formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cin = $_POST['cin']; // On garde le CIN pour WHERE
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];

    $sql = "UPDATE clients SET nom=?, prenom=?, telephone=?, email=? WHERE cin=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $nom, $prenom, $telephone, $email, $cin);

    if ($stmt->execute()) {
        header("Location: gestionClient.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Erreur lors de la mise à jour.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Modifier le client : <?= htmlspecialchars($clients['cin'] ?? '') ?></h2>

    <form method="POST">
        <input type="hidden" name="cin" value="<?= htmlspecialchars($clients['cin'] ?? '') ?>">

        <div class="mb-3">
            <label class="form-label">Nom :</label>
            <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($clients['nom'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Prénom :</label>
            <input type="text" class="form-control" name="prenom" value="<?= htmlspecialchars($clients['prenom'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Téléphone :</label>
            <input type="text" class="form-control" name="telephone" value="<?= htmlspecialchars($clients['telephone'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email :</label>
            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($clients['email'] ?? '') ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="gestionClient.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>
