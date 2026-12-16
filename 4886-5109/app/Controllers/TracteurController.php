<?php
namespace App\Controllers;

use Flight;
use PDO;
use App\Models\TracteurModel;

class TracteurController
{
    public function liste(): void
    {
        $model = new TracteurModel(Flight::db());
        Flight::render('liste', ['liste' => $model->findAll()]);
    }
    public function intervention(): void
    {
        $model = new TracteurModel(Flight::db());
        Flight::render('intervention', null);
    }
    public function addintervention(): void
    {   var_dump(Flight::request()->query);
        $id_chauffeur = (int)trim(Flight::request()->query->chauffeur);
        $id_tracteur = (int)trim(Flight::request()->query->tracteur);
        $parcelle =(int) trim(Flight::request()->query->parcelles);
        $ha = (int)trim(Flight::request()->query->hectare);
        $recette = (int)trim(Flight::request()->query->recette);
        $gasoil = (int)trim(Flight::request()->query->gasoil);
        $model = new TracteurModel(Flight::db());
        echo "gasoil";
        $model->ajouterIntervention($id_chauffeur, $id_tracteur, $parcelle ,$ha, $recette, $gasoil);
        echo "ato";
        Flight::redirect('/');
    }



    // Flight transmet les paramètres d'URL sous forme de chaîne
   /* public function show(string $id): void
    {
        $model = new TracteurModel(Flight::db());
        $etudiant = $model->find((int) $id);
        if ($etudiant === null) {
            Flight::notFound();
            return;
        }
        Flight::render('fiche', ['e' => $etudiant]);
    }
    

    public function showInput(): void
    {
        Flight::render('input');
    }

    public function saveInput(): void
    {
        $nom = trim(Flight::request()->query->nom);
        $prenom = trim(Flight::request()->query->prenom);
        $email = trim(Flight::request()->query->email);
        $promo = trim(Flight::request()->query->promo);

        if ($nom === '' || $prenom === '') {
            Flight::render('input', ['error' => 'Tous les champs sont obligatoires.']);
            return;
        }
        $pdo = new PDO('sqlite:' . __DIR__ . '/../../querybase/app.sqlite');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $model = new TracteurModel($pdo);
        $model->ajouter($nom, $prenom, $email ,$promo) ;

        // Redirige vers la liste après insertion
        Flight::redirect('/');
    }

    public function showmodif(): void
    {
        Flight::render('modifier');
    }


        public function verifmodif(string $id): void
    {
        $nom = trim(Flight::request()->query->nom);
        $prenom = trim(Flight::request()->query->prenom);
        $email = trim(Flight::request()->query->email);
        $promo = trim(Flight::request()->query->promo);

        if ($nom === '' || $prenom === '') {
            Flight::render('modifier', ['error' => 'Tous les champs sont obligatoires.']);
            return;
        }
        $pdo = new PDO('sqlite:' . __DIR__ . '/../../querybase/app.sqlite');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $model = new TracteurModel($pdo);
        $model->modifier($id, $nom, $prenom, $email ,$promo) ;
 Flight::redirect('/');
        // Redirige vers la liste après insertion
        Flight::redirect('/');
    }

        public function supprimer(string $id): void
    {
        
        $pdo = new PDO('sqlite:' . __DIR__ . '/../../querybase/app.sqlite');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $model = new TracteurModel($pdo);
        $model->supprimer($id);

        // Redirige vers la liste après insertion
        Flight::redirect('/');
    }*/
}

