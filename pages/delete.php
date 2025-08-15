<?php
if (isset($_GET['matricule'])) {
    $matricule = $_GET['matricule'];

    // Connexion
    $conn = new mysqli("localhost", "root", "", "voitures");
    if ($conn->connect_error) {
        die("Erreur de connexion: " . $conn->connect_error);
    }

    // Suppression sécurisée
    $stmt = $conn->prepare("DELETE FROM cars WHERE matricule = ?");
    $stmt->bind_param("s", $matricule);

    if ($stmt->execute()) {
        header("Location: gestionDeVoiture.php");
        exit();
    } else {
        echo "Erreur lors de la suppression.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Aucun matricule fourni.";
}
?>

