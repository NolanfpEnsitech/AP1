
<?php
session_start();

if (!isset($_SESSION['login'])) {
    echo "Vous devez être connecté.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération sécurisée des données du formulaire
    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $nom = htmlspecialchars(trim($_POST['nom']));
    $identifiant = htmlspecialchars(trim($_POST['identifiant']));

    // Connexion à la BDD
    $connexion = mysqli_connect("localhost", "u937355202_NolanFurtado", "Nolan4765&", "u937355202_NolanFurtadoBD");

    if (!$connexion) {
        die("Erreur de connexion à la base de données.");
    }

    // On récupère l'ID de l'utilisateur connecté
    $login = $_SESSION['login'];
    $res = mysqli_query($connexion, "SELECT id FROM stagito_utilisateurs WHERE identifiant = '$login'");
    $user = mysqli_fetch_assoc($res);
    $id_user = $user['id'] ?? null;

    if (!$id_user) {
        echo "Utilisateur introuvable.";
        exit;
    }

    // Mise à jour sécurisée
    $update = mysqli_prepare($connexion, "UPDATE stagito_utilisateurs SET prenom = ?, nom = ?, identifiant = ? WHERE id = ?");
    mysqli_stmt_bind_param($update, "sssi", $prenom, $nom, $identifiant, $id_user);

    if (mysqli_stmt_execute($update)) {
        echo "✅ Informations mises à jour avec succès. <a href='index.html'>Déconnexion</a>";
    } else {
        echo "❌ Erreur lors de la mise à jour : " . mysqli_error($connexion);
    }

    mysqli_stmt_close($update);
    mysqli_close($connexion);
} else {
    echo "Méthode non autorisée.";
}
?>
