<?php

echo "🟢 MINI PROJET — Jeu du Nombre Secret 🎯\n";
echo "Bienvenue dans le jeu du Nombre Secret !\n";
echo "Devinez un nombre entre 1 et 100.\n";



switch (readline("Choisissez le niveau de difficulté (1- Facile, 2- Moyen, 3- Difficile) : ")) {
    case '1':
        $tentatives = 10;
        echo "Niveau Facile sélectionné. Vous avez $tentatives tentatives.\n";
        break;
    case '2':
        $tentatives = 7;
        echo "Niveau Moyen sélectionné. Vous avez $tentatives tentatives.\n";
        break;
    case '3':
        $tentatives = 5;
        echo "Niveau Difficile sélectionné. Vous avez $tentatives tentatives.\n";
        break;
    default:
        $tentatives = 10;
        echo "Niveau invalide. Niveau Facile par défaut. Vous avez $tentatives tentatives.\n";
        break;
}

$secret = rand(1,100);
print_r($secret ); // À supprimer ou commenter pour la version finale du jeu
$essai = 0;

while ($essai < $tentatives) {
    $guess = (int)readline("Entrez votre essai : ");
    $essai++;
     if ($guess < $secret) {
        echo "Le nombre secret est plus grand que $guess.\n";
    } elseif ($guess > $secret) {
        echo "Le nombre secret est plus petit que $guess.\n";
    } else {
        echo "🎉 Félicitations ! Vous avez trouvé le nombre secret $secret en $essai essais.\n";
        exit;
    }
}
echo "\n";

echo "❌ Désolé, vous avez épuisé vos tentatives. Le nombre secret était $secret.\n";