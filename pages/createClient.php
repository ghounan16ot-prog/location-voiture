<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $cin = $_POST['cin'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];



    // Connexion
    $conn = new mysqli("localhost", "root", "", "voitures");
    if ($conn->connect_error) {
        die("Erreur connexion: " . $conn->connect_error);
    }

    // Requête corrigée
    $sql = "INSERT INTO clients (nom, prenom, cin, telephone, email)VALUES ('$nom', '$prenom', '$cin', '$telephone', '$email')";


    if ($conn->query($sql) === TRUE) {
        header("Location: gestionClient.php");
        exit();
    } else {
        echo "Erreur : " . $conn->error;
    }

    $conn->close();
} else {
    echo "Erreur : formulaire non envoyé.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Formulaire d'ajout d'un client</h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label for="nom" class="form-label">Nom :</label>
            <input type="text" class="form-control" name="nom" id="nom" required>
        </div>
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom :</label>
            <input type="text" class="form-control" name="prenom" id="prenom" required>
        </div>
        <div class="mb-3">
            <label for="cin" class="form-label">CIN :</label>
            <input type="text" class="form-control" name="cin" id="cin" required>
        </div>
        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone :</label>
            <input type="text" class="form-control" name="telephone" id="telephone" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email :</label>
            <input type="email" class="form-control" name="email" id="email">
        </div>

        <button type="submit" class="btn btn-primary">Ajouter Client</button>
    </form>
</div>
</body>
</html>

