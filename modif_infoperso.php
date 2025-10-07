
<?php
session_start();


if (!isset($_SESSION['login'])) {
    echo "<p class='error'>Vous devez être connecté pour modifier vos informations</p>";
    exit;
}

$login = $_SESSION['login'];

// Connexion à la base de données
$connexion = mysqli_connect("localhost", "u937355202_NolanFurtado", "Nolan4765&", "u937355202_NolanFurtadoBD");

if (!$connexion) {
    die("<p class='error'>Erreur de connexion à la base de données.</p>");
}

// Récupération ID de l'utilisateur connecté
$requeteUser = "SELECT id FROM stagito_utilisateurs WHERE identifiant = '$login'";
$resultatUser = mysqli_query($connexion, $requeteUser);
$utilisateur = mysqli_fetch_assoc($resultatUser);
$id_utilisateur = $utilisateur['id'] ?? null;

if (!$id_utilisateur) {
    echo "<p class='error'>Utilisateur introuvable.</p>";
    exit;
}

// Récupération  infos de l'utilisateur
$requete = "SELECT * FROM stagito_utilisateurs WHERE id = $id_utilisateur";
$resultat = mysqli_query($connexion, $requete);

if (mysqli_num_rows($resultat) == 1) {
    $utilisateur = mysqli_fetch_assoc($resultat);
    ?>

    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Modifier les informations</title>
    </head>
    <body>
        <h2>Modifier les informations</h2>
        <form method="POST" action="modif_infotraitement.php"> 
            <input type="hidden" name="id" value="<?= $utilisateur['id'] ?>">
            <label>vos Informations :</label><br><br>

            <label>Nom :</label><br>
            <textarea name="nom" rows="6" cols="50"><?= htmlspecialchars($utilisateur['nom']) ?></textarea><br><br>
            <label>Prénom :</label><br>
            <textarea name="prenom" rows="6" cols="50"><?= htmlspecialchars($utilisateur['prenom']) ?></textarea><br><br>
            <label>Identifiant :</label><br>
            <textarea name="identifiant" rows="6" cols="50"><?= htmlspecialchars($utilisateur['identifiant']) ?></textarea><br><br>
            <button type="submit">Enregistrer les modifications</button>
        </form>
    </body>
    </html>

    <?php
} else {
    echo "<p class='error'>Informations introuvables.</p>";
}
?>
