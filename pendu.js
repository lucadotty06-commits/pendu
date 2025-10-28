/**
 * Fonction de dessin du pendu sur le canvas HTML5
 * Dessine progressivement le pendu en fonction du nombre d'erreurs
 * 
 * @param {number} erreurs - Nombre d'erreurs commises (0 à 5)
 * 
 * Étapes de dessin :
 * - 0 erreur : Potence complète
 * - 1 erreur : Tête
 * - 2 erreurs : Corps
 * - 3 erreurs : Bras gauche
 * - 4 erreurs : Bras droit
 * - 5 erreurs : Jambes + visage triste (game over)
 */
function dessinerPendu(erreurs) {
    // Récupère le canvas et son contexte 2D
    const canvas = document.getElementById('pendu');
    const ctx = canvas.getContext('2d');
    
    // Efface complètement le canvas pour redessiner
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Configuration générale du style de dessin
    ctx.strokeStyle = '#333';  // Couleur des lignes
    ctx.lineWidth = 3;         // Épaisseur des lignes
    ctx.lineCap = 'round';     // Extrémités arrondies
    
    /* ===== DESSIN DE LA POTENCE (toujours visible) ===== */
    
    // Base horizontale de la potence
    ctx.beginPath();
    ctx.moveTo(20, 380);   // Point de départ (gauche)
    ctx.lineTo(180, 380);  // Point d'arrivée (droite)
    ctx.stroke();
    
    // Poteau vertical de la potence
    ctx.beginPath();
    ctx.moveTo(60, 380);   // Bas du poteau
    ctx.lineTo(60, 20);    // Haut du poteau
    ctx.stroke();
    
    // Poutre horizontale en haut
    ctx.beginPath();
    ctx.moveTo(60, 20);    // Départ du poteau
    ctx.lineTo(200, 20);   // Fin de la poutre
    ctx.stroke();
    
    // Corde de pendaison
    ctx.beginPath();
    ctx.moveTo(200, 20);   // Haut de la corde
    ctx.lineTo(200, 60);   // Bas de la corde
    ctx.stroke();
    
    /* ===== DESSIN DU BONHOMME (selon le nombre d'erreurs) ===== */
    
    // 1ère erreur : Dessine la tête
    if (erreurs >= 1) {
        ctx.beginPath();
        ctx.arc(200, 80, 20, 0, Math.PI * 2);  // Cercle : x=200, y=80, rayon=20
        ctx.stroke();
    }
    
    // 2ème erreur : Dessine le corps
    if (erreurs >= 2) {
        ctx.beginPath();
        ctx.moveTo(200, 100);   // Haut du corps (sous la tête)
        ctx.lineTo(200, 180);   // Bas du corps
        ctx.stroke();
    }
    
    // 3ème erreur : Dessine le bras gauche
    if (erreurs >= 3) {
        ctx.beginPath();
        ctx.moveTo(200, 120);   // Épaule
        ctx.lineTo(160, 150);   // Main gauche
        ctx.stroke();
    }
    
    // 4ème erreur : Dessine le bras droit
    if (erreurs >= 4) {
        ctx.beginPath();
        ctx.moveTo(200, 120);   // Épaule
        ctx.lineTo(240, 150);   // Main droite
        ctx.stroke();
    }
    
    // 5ème erreur : Dessine les jambes et le visage triste (GAME OVER)
    if (erreurs >= 5) {
        // Jambe gauche
        ctx.beginPath();
        ctx.moveTo(200, 180);   // Bas du corps
        ctx.lineTo(170, 240);   // Pied gauche
        ctx.stroke();
        
        // Jambe droite
        ctx.beginPath();
        ctx.moveTo(200, 180);   // Bas du corps
        ctx.lineTo(230, 240);   // Pied droit
        ctx.stroke();
        
        /* ===== VISAGE TRISTE ===== */
        
        // Change la couleur en rouge pour le visage
        ctx.strokeStyle = '#ff0000';
        ctx.lineWidth = 2;
        
        // Œil gauche (forme de X)
        ctx.beginPath();
        ctx.moveTo(192, 75);
        ctx.lineTo(197, 80);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(197, 75);
        ctx.lineTo(192, 80);
        ctx.stroke();
        
        // Œil droit (forme de X)
        ctx.beginPath();
        ctx.moveTo(203, 75);
        ctx.lineTo(208, 80);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(208, 75);
        ctx.lineTo(203, 80);
        ctx.stroke();
        
        // Bouche triste (arc inversé)
        ctx.beginPath();
        ctx.arc(200, 92, 8, 0.2 * Math.PI, 0.8 * Math.PI);
        ctx.stroke();
    }
}