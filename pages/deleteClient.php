<?php
if (isset($_GET['cin'])) {
    $cin = $_GET['cin'];

    $conn = new mysqli("localhost", "root", "", "voitures");
    if ($conn->connect_error) {
        die("Erreur de connexion: " . $conn->connect_error);
    }
    $stmt = $conn->prepare("DELETE FROM clients WHERE cin = ?");
    $stmt->bind_param("s", $cin);

    if ($stmt->execute()) {
        header("Location: gestionClient.php");
        exit();
    } else {
        echo "Erreur lors de la suppression.";
    }
    $stmt->close();
    $conn->close();
} else {
    echo "Aucun cin fourni.";
}
?>


