<?php

$commands = [];

// for ($i = 0; $i < 3; $i++) {
// //     $line = readline("Command: ");
//     $commands[] = $line;
// }

// echo "\nCommandes entrées :\n";
// print_r($commands);

// MINI PROJET PHP CONSOLE : Gestion Utilisateurs (Array)
$users = [];

while ($p = true) {
        echo "\n=== Gestion Utilisateurs ===\n";
        echo "1. Ajouter des utilisateurs\n";
        echo "2. Afficher la liste des utilisateurs\n";
        echo "3. Supprimer un utilisateur\n";
        echo "4. Quitter\n";

        $choix = readline("Choisir une option : ");



        switch ($choix) {
                case "1":
                        do {
                                $input = readline("Entrez le nom de l'utilisateur (0 pour menu) : ");
                                if ($input != "0") {
                                        $users[] = $input;
                                        echo "Utilisateur '$input' ajouté ✅\n";
                                }
                        } while ($input != "0");
                        break;
                case "2":
                        // print_r($users);

                        foreach ($users as $user) {
                                echo "$user\n";
                        }
                        break;
                case "3":
                        // 3.Supprimer un utilisateur
                        echo "3.Supprimer un utilisateur";
                        if (empty($users)) {
                                echo "Aucun utilisateur à supprimer ❌\n";
                        }else{
                                echo "";
                                foreach($users as $i => $user){
                                        echo "\n$user (index: " . ($i+1) . ")";
                                }
                        }
                        $index = readline("\nEntrez l'index de l'utilisateur à supprimer (0 pour annuler) : ");
                        
                               if ($index != 0) {
                                array_splice($users,$index - 1,1);

                                echo "Utilisateur supprimé ✅\n";

                               }else{
                                echo "Suppression annulée ❌\n";
                               }

                        
                        break;

                case "4":
                        echo "4.Quitter";
                        $p = false;
                        exit;
                        break;

                default:
                        echo "Option invalide ❌\n";
                        break;
        }
}
