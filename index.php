<?php


// Démarre ou reprend la session PHP pour stocker les données du jeu
session_start();

/**
 * Liste des mots disponibles pour le jeu
 * Tous les mots sont en majuscules pour simplifier les comparaisons
 */
$trouverMot = array(
    'SEMILLANT', 'COLLINAIRE', 'DAMASQUINE', 'CHASUBLE', 
    'HIEMALE', 'EXHAUSTEUR', 'PERCLUS', 'PETRICHOR', 
    'IMMARCESCIBLE', 'CALLIPYGE', 'OBJURGATION', 'DYSTOPIE', 
    'PENDRILLON', 'ASSUETUDE', 'VERBATIM', 'BERGAMASQUE', 
    'ANONCHALIR', 'COMPENDIEUX'
);

// Affichage de l'en-tête de la page
echo "<h1>Jeu du pendu (avec pendu...)</h1>";
echo "<hr></hr>";

/**
 * Gestion du bouton "Nouveau mot"
 * Réinitialise toutes les variables de session et redirige vers la page d'accueil
 */
if (isset($_POST['nouveau_mot']))
{
    unset($_SESSION['mot']);
    unset($_SESSION['mot_cacher']);
    unset($_SESSION['erreurs']);
    header('Location: index.php');
    exit();
}

/**
 * Gestion du reset automatique après victoire/défaite
 * Appelé via l'URL avec le paramètre ?reset=1
 */
if (isset($_GET['reset'])) {
    unset($_SESSION['mot']);
    unset($_SESSION['mot_cacher']);
    unset($_SESSION['erreurs']);
    header('Location: index.php');
    exit();
}

/**
 * Initialisation d'un nouveau mot si aucun mot n'est en cours
 * Sélectionne aléatoirement un mot dans le tableau $trouverMot
 */
if (!isset($_SESSION['mot']))
{
    $size = count($trouverMot);
    $mot = $trouverMot[rand(0, $size - 1)];
    $_SESSION['mot'] = $mot;
}

/**
 * Initialisation du compteur d'erreurs
 * Commence à 0 pour une nouvelle partie
 */
if (!isset($_SESSION['erreurs']))
{
    $_SESSION['erreurs'] = 0;
}

// Récupère le mot à deviner depuis la session
$mot = $_SESSION['mot'];

/**
 * Initialisation du mot masqué
 * Affiche uniquement la première et la dernière lettre
 * Exemple : DYSTOPIE devient D______E
 */
if (!isset($_SESSION['mot_cacher']))
{
    $_SESSION['mot_cacher'] = $mot[0] . str_repeat("_", (int)(iconv_strlen($mot) - 2)) . $mot[iconv_strlen($mot) - 1];
}

/**
 * Affiche le mot avec les lettres trouvées
 * Les lettres découvertes par le joueur sont affichées en jaune
 * Les underscores représentent les lettres non découvertes
 * 
 * @return void
 */
function ft_update_word()
{
    echo "<table>";
    echo "<tr>";
    
    // Parcourt chaque caractère du mot masqué
    for ($i=0; $i < (int)(iconv_strlen($_SESSION['mot_cacher'])); $i++) { 
        // Les première et dernière lettres, ainsi que les underscores sont en couleur normale
        if ($i == 0 || $i == (int)(iconv_strlen($_SESSION['mot_cacher']) - 1) || $_SESSION['mot_cacher'][$i] == "_")
            echo "<td>" . htmlspecialchars($_SESSION['mot_cacher'][$i] ). "</td>";
        else
            // Les lettres découvertes sont affichées en jaune
            echo "<td class='yellow'>" . htmlspecialchars($_SESSION['mot_cacher'][$i]) . "</td>";
    }
    
    echo "</tr>";
    echo "</table>";
}

/**
 * Traitement de la lettre proposée par le joueur
 * Vérifie si la lettre est présente dans le mot et met à jour l'affichage
 */
if (isset($_POST['lettre']))
{
    // Convertit la lettre en majuscule pour la comparaison
    $lettre = strtoupper($_POST['lettre']);
    
    // Vérifie que l'entrée est bien une seule lettre alphabétique
    if (iconv_strlen($lettre) == 1 && ctype_alpha($lettre))
    {
        $lettre_trouvee = false;
        
        // Parcourt chaque lettre du mot à deviner
        for ($i=0; $i < iconv_strlen($mot); $i++)
        { 
            // Si la lettre proposée correspond à une lettre du mot
            if ($mot[$i] == $lettre)
            {
                // Révèle la lettre dans le mot masqué
                $_SESSION['mot_cacher'][$i] = $mot[$i];
                $lettre_trouvee = true;
            }
        }
        
        // Si la lettre n'est pas dans le mot, incrémente le compteur d'erreurs
        if ($lettre_trouvee == false) {
            $_SESSION["erreurs"] += 1;
        }
        
        ft_update_word();
    }
    else
        ft_update_word();
}
else
    ft_update_word();

/**
 * Affiche le compteur d'erreurs (uniquement s'il y a au moins une erreur)
 * Maximum 5 erreurs avant la défaite
 */
if ((int)($_SESSION['erreurs']) != 0) {
    echo "<p>Erreurs : " . htmlspecialchars($_SESSION['erreurs']) . " / 5</p>";
}

/**
 * Réinitialise complètement la partie
 * Supprime toutes les variables de session et redirige
 * 
 * @return void
 */
function ft_reset()
{
    unset($_SESSION['mot']);
    unset($_SESSION['mot_cacher']);
    unset($_SESSION['erreurs']);
    header('Location: index.php');
    exit();
}

/**
 * Vérification des conditions de fin de partie
 * - Défaite : 5 erreurs atteintes
 * - Victoire : le mot est entièrement découvert
 */
$partie_terminee = false;
$message_fin = "";

// Condition de défaite : 5 erreurs
if ((int)($_SESSION['erreurs']) == 5) {
    $partie_terminee = true;
    $message_fin = "Perdu ! Le mot était : " . htmlspecialchars($mot);
} 
// Condition de victoire : le mot masqué est identique au mot original
else if ($mot == $_SESSION['mot_cacher']) {
    $partie_terminee = true;
    $message_fin = "Gagné ! Bravo ! 🎉";
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pendu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Message de fin de partie (victoire ou défaite) -->
    <!-- Affiché uniquement si la partie est terminée -->
    <?php if ($partie_terminee): ?>
        <div id="message-fin" class="message-fin">
            <h2><?php echo $message_fin; ?></h2>
        </div>
    <?php endif; ?>

    <!-- Canvas HTML5 pour dessiner le pendu -->
    <canvas id="pendu" width="300" height="400"></canvas>
    
    <!-- Formulaire de saisie de lettre -->
    <form action="index.php" method="post">
        <input type="text" id="lettre" name="lettre" placeholder="choisissez une lettre" required>
        <button type="submit">Essayer</button>
    </form>
    
    <!-- Formulaire pour démarrer une nouvelle partie manuellement -->
    <form action="index.php" method="post">
        <button type="submit" name="nouveau_mot" id="nouveau_mot">Nouveau mot</button>
    </form>
    
    <!-- Chargement du script JavaScript pour dessiner le pendu -->
    <script src="pendu.js"></script>
    <script>
        // Récupère le nombre d'erreurs depuis PHP
        const erreurs = <?php echo (int)$_SESSION['erreurs']; ?>;
        
        // Dessine le pendu en fonction du nombre d'erreurs
        dessinerPendu(erreurs);
        
        // Si la partie est terminée, attendre 3 secondes puis rediriger
        <?php if ($partie_terminee): ?>
            setTimeout(function() {
                // Redirige vers index.php avec le paramètre reset pour réinitialiser la partie
                window.location.href = 'index.php?reset=1';
            }, 3000); // Délai de 3000 millisecondes (3 secondes)
        <?php endif; ?>
    </script>
</body>
</html>