<?php
// ---------------------------------------------------------
// detail-actualite.php
// Page qui affiche le détail complet d'UNE actualité.
// Pour l'instant les données sont codées "en dur" (pas de base
// de données) : tu pourras les remplacer plus tard par une
// requête SQL (SELECT ... WHERE id = ...).
// ---------------------------------------------------------

// On récupère l'identifiant de l'actualité passé dans l'URL,
// par exemple : detail-actualite.php?id=1
// Si aucun id n'est fourni, on met 1 par défaut.
$id = isset($_GET['id']) ? (int) $_GET['id'] : 1;

// Un petit tableau qui simule une "base de données" d'actualités.
// Chaque actualité est un tableau associatif (clé => valeur).
$actualites = [
    1 => [
        "titre"   => "Ouverture d'un nouveau service de pédiatrie",
        "date"    => "15 décembre 2026",
        "image"   => "imgs/campagne-vaccination.jpg",
        "resume"  => "La clinique renforce son offre de soins pour les enfants.",
        "contenu" => "Nous sommes heureux d'annoncer l'ouverture de notre nouveau
            service de pédiatrie, équipé des dernières technologies médicales.
            Notre équipe de pédiatres qualifiés est désormais disponible du
            lundi au samedi pour accueillir vos enfants dans un cadre rassurant
            et adapté à leurs besoins.",
    ],
    2 => [
        "titre"   => "Campagne de vaccination gratuite",
        "date"    => "2 décembre 2026",
        "image"   => "imgs/horaire-visite.jpg",
        "resume"  => "Une campagne de vaccination est organisée ce mois-ci.",
        "contenu" => "Dans le cadre de notre mission de santé publique, la
            clinique organise une campagne de vaccination gratuite ouverte à
            tous les patients. Les vaccins concernés et les horaires sont
            disponibles à l'accueil.",
    ],
];

// On vérifie que l'id demandé existe bien dans notre tableau.
// Si oui, on récupère l'actualité correspondante.
// Si non, on affiche un message d'erreur simple.
$actualite = isset($actualites[$id]) ? $actualites[$id] : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>
        <?php echo $actualite ? htmlspecialchars($actualite['titre']) : "Actualité introuvable"; ?>
    </title>
    <link rel="stylesheet" href="styles/detaill-actualite.css">
    <link rel="stylesheet" href="styles/actualite.css">
    <link rel="stylesheet" href="styles/navigation.css">
    <link rel="stylesheet" href="styles/footer.css">
</head>
<body>
<?php include "navigation.php"?>
<main class="actu-detail">

    <?php if ($actualite): ?>

        <!-- Fil d'Ariane : permet de revenir en arrière facilement -->
        <nav class="actu-fil">
            <a href="index.php">Accueil</a> &gt;
            <a href="index.php#actualites">Actualités</a> &gt;
            <span><?php echo htmlspecialchars($actualite['titre']); ?></span>
        </nav>

        <!-- Image principale de l'actualité -->
        <div class="actu-image">
            <img src="<?php echo htmlspecialchars($actualite['image']); ?>"
                 alt="<?php echo htmlspecialchars($actualite['titre']); ?>">
        </div>

        <!-- Titre et date -->
        <div class="actu-entete">
            <h1><?php echo htmlspecialchars($actualite['titre']); ?></h1>
            <p class="actu-date">Publié le <?php echo htmlspecialchars($actualite['date']); ?></p>
        </div>

        <!-- Contenu complet de l'actualité -->
        <div class="actu-contenu">
            <p><?php echo nl2br(htmlspecialchars($actualite['contenu'])); ?></p>
        </div>

        <!-- Lien de retour -->
        <a href="index.php#actualites" class="actu-retour">&larr; Retour aux actualités</a>

    <?php else: ?>

        <!-- Cas où l'id dans l'URL ne correspond à aucune actualité -->
        <p class="actu-erreur">Désolé, cette actualité n'existe pas.</p>
        <a href="index.php" class="actu-retour">&larr; Retour à l'accueil</a>

    <?php endif; ?>

</main>
<?php include "actualite.php"?>
<?php include "footer.php"?>
</body>
</html>