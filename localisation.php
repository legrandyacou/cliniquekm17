<?php

$localisation = [
    'adresse'   => '12 Avenue des Jardins, Abidjan, Côte d\'Ivoire',
    'telephone' => '+225 01 23 45 67 89',
    'email'     => 'contact@cliniquesante.ci',
    'horaires'  => 'Lun - Sam : 7h00 - 19h00',
    'carte'     => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d0!2d0!3d0!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1',
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>localisation</title>
    <style>
        
    /* --- Section Localisation --- */
    #localisation {
        background: #eef3f1;
    }
    .localisation-content {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        align-items: stretch;
    }
    .info-contact {
        flex: 1;
        min-width: 260px;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .info-contact p {
        margin: 12px 0;
        font-size: 1em;
    }
    .carte {
        flex: 2;
        min-width: 280px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .carte iframe {
        display: block;
    }

    @media (max-width: 600px) {
        h2 { font-size: 1.5em; }
    }
    </style>
</head>
<body>
    <!-- ============ SECTION : LOCALISATION ============ -->
<section id="localisation">
    <h2>Notre Localisation</h2>
    <div class="localisation-content">
        <div class="info-contact">
            <p><i class="fa-solid fa-location-dot"></i> <strong>Adresse :</strong><br>
               <?php echo htmlspecialchars($localisation['adresse']); ?></p>
            <p><i class="fa-solid fa-phone"></i> <strong>Téléphone :</strong><br>
               <?php echo htmlspecialchars($localisation['telephone']); ?></p>
            <p><i class="fa-solid fa-envelope"></i> <strong>Email :</strong><br>
               <?php echo htmlspecialchars($localisation['email']); ?></p>
            <p><i class="fa-solid fa-clock"></i> <strong>Horaires :</strong><br>
               <?php echo htmlspecialchars($localisation['horaires']); ?></p>
        </div>
        <div class="carte">
            <iframe
                src="<?php echo htmlspecialchars($localisation['carte']); ?>"
                width="100%" height="380" style="border:0;"
                allowfullscreen loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

</body>
</html>