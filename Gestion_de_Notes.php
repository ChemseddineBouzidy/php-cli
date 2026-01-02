<?php
// Gestion_de_Notes.php
echo "Gestionb de Notes";
$notes = [];



do {
    $input = readline("Entrez une note (ou 'q' pour quitter) : ");
   
    if ($input === "q") {
        break;
    }

    if (is_numeric($input) && $input >= 0 && $input <= 20) {
        $notes[] = (float)$input;
    } else {
        echo "Erreur : veuillez entrer une note entre 0 et 20.\n";
    }
} while ($input != "q");


echo "===  Notes Entrées ===\n";
foreach ($notes as $note) {
    echo "$note\n";
}
echo "La moyenne ";

if (count($notes) > 0) {
    $moyenne = array_sum($notes) / count($notes);
    echo "des notes est : " . number_format($moyenne, 2) . "\n";
} else {
    echo "Aucune note entrée.\n";
}

echo " ";
if (count($notes) > 0) {
    $max = max($notes);
    $min = min($notes);
    echo "La note maximale est : $max\n";
    echo "La note minimale est : $min\n";
} else {
    echo "Aucune note entrée pour déterminer le maximum et le minimum.\n";
}

if ($moyenne >= 10) {
    echo "Félicitations, vous avez la réussite ! 🎉\n";
} else {
    // non reussite
    echo "non admit 😞\n";
    echo "Travaillez plus dur pour améliorer vos notes.\n";

}

