<?php
include_once __DIR__ . '/../models/model.php';

class control {
    private $model;

    public function __construct() {
        $this->model = new model();
    }

    // Méthode 1 : Gérer l'ajout d'une tâche/recette
    public function trait() {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            // Sécurité : Vérifier si le fichier a bien été soumis sans erreur
            $file = $_FILES["file"] ?? null;
        
            if ($title === '' || strlen($title) < 2) {
                $errors['title'] = 'Le titre est obligatoire (minimum 2 caractères).';
            }

            if (!$file || $file['error'] !== 0) {
                $errors['file'] = 'Veuillez sélectionner une image valide.';
            }
          
            // On ne fait les traitements lourds (dossier + upload + BDD) QUE s'il n'y a aucune erreur
            if (empty($errors)) {
                $tmp = $file["tmp_name"];
                $uploadDir = __DIR__ . '/../uploads/';
                
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                // Générer un nom unique pour éviter d'écraser un fichier existant du même nom
                $filename = time() . '_' . basename($file["name"]);
                $destinationPath = $uploadDir . $filename;
                $destination = 'uploads/' . $filename;

                // On déplace le fichier ici, maintenant qu'on est sûr de sauvegarder
                if (move_uploaded_file($tmp, $destinationPath)) {
                    $tab = [
                        ":title" => $title,
                        ":description" => $description,
                        ":created_at" => date('Y-m-d H:i:s'),
                        ":file" => $destination
                    ];
                    
                    $this->model->save($tab);
                    
                    // Redirection pour éviter de renvoyer le formulaire en actualisant
                    header('Location: index.php?action=liste&success=1');
                    exit;
                }
            }
        }
        
        // Si on arrive ici, c'est soit qu'on est en GET (affichage simple), soit qu'il y a eu des erreurs
        include 'vue/recipe_form.php';
    }

    // Méthode 2 : Gérer l'affichage de la liste
    public function redd() {
        $recipes = $this->model->read();
        include 'vue/recipe_liste.php';
    }
}