<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matricule = $_POST['matricule'];
    $marque = $_POST['marque'];
    $modele = $_POST['modele'];
    $annee = $_POST['annee'];
    $prix = $_POST['prix'];
    $statut = $_POST['statut'];
    $tmpName = $_FILES['image']['tmp_name'];
    $imageName = $_FILES['image']['name'];
    move_uploaded_file($tmpName, "images/" . $imageName);

    echo "<p>Image téléchargée avec succès !</p>";
    echo "<img src='images/$imageName' style='width:200px'>";


    error_log("ha erreur ");
    error_log($marque);


    // Connexion
    $conn = new mysqli("localhost", "root", "", "voitures");
    if ($conn->connect_error) {
        die("Erreur connexion: " . $conn->connect_error);
    }

    // Requête corrigée
    $sql = "INSERT INTO cars (matricule , marque, modele, annee, prix, statut, image ) VALUES ('$matricule','$marque', '$modele', '$annee', '$prix', '$statut','$imageName')";

    if ($conn->query($sql) === TRUE) {
        header("Location: gestionDeVoiture.php");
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
    <title>Ajouter une voiture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4">Ajouter une voiture</h2>

    <form action="create.php" method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label for="matricule" class="form-label">Matricule :</label>
            <input type="text" class="form-control" name="matricule" id="matricule" required>
        </div>

        <div class="mb-3">
            <label for="marque" class="form-label">Marque :</label>
            <input type="text" class="form-control" name="marque" id="marque" required>
        </div>

        <div class="mb-3">
            <label for="modele" class="form-label">Modèle :</label>
            <input type="text" class="form-control" name="modele" id="modele" required>
        </div>

        <div class="mb-3">
            <label for="annee" class="form-label">Année :</label>
            <input type="date" class="form-control" name="annee" id="annee" required>
        </div>

        <div class="mb-3">
            <label for="prix" class="form-label">Prix par jour (en MAD) :</label>
            <input type="number" class="form-control" name="prix" id="prix" required>
        </div>

        <div class="mb-3">
            <label for="statut" class="form-label">Statut :</label>
            <select class="form-control" name="statut" id="statut" required>
                <option value="disponible">Disponible</option>
                <option value="louée">Louée</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image de la voiture :</label>
            <input type="file" class="form-control" name="image" id="image" accept="image/*" >
        </div>

        <button type="submit" class="btn btn-primary">Ajouter la voiture</button>
    </form>
</div>

</body>
</html>

