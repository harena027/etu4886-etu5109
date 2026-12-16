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
    {   
        $id_chauffeur = (int)trim(Flight::request()->data->chauffeur ?? '');
        $id_tracteur = (int)trim(Flight::request()->data->tracteur ?? '');
        $parcelle = trim(Flight::request()->data->parcelles ?? '');
        $ha = (int)trim(Flight::request()->data->hectare ?? '');
        $date_debut = trim(Flight::request()->data->date_debut ?? '');
        $date_fin = trim(Flight::request()->data->date_fin ?? '');
        $recette = (int)trim(Flight::request()->data->recette ?? '');
        $gasoil = (int)trim(Flight::request()->data->gasoil ?? '');
        $model = new TracteurModel(Flight::db());
        Flight::render('liste', ['liste' => $model->ajouterIntervention($id_chauffeur, $id_tracteur, $parcelle , $ha, $date_debut, $date_fin, $recette, $gasoil)]);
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
        $nom = trim(Flight::request()->data->nom ?? '');
        $prenom = trim(Flight::request()->data->prenom ?? '');
        $email = trim(Flight::request()->data->email ?? '');
        $promo = trim(Flight::request()->data->promo ?? '');

        if ($nom === '' || $prenom === '') {
            Flight::render('input', ['error' => 'Tous les champs sont obligatoires.']);
            return;
        }
        $pdo = new PDO('sqlite:' . __DIR__ . '/../../database/app.sqlite');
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
        $nom = trim(Flight::request()->data->nom ?? '');
        $prenom = trim(Flight::request()->data->prenom ?? '');
        $email = trim(Flight::request()->data->email ?? '');
        $promo = trim(Flight::request()->data->promo ?? '');

        if ($nom === '' || $prenom === '') {
            Flight::render('modifier', ['error' => 'Tous les champs sont obligatoires.']);
            return;
        }
        $pdo = new PDO('sqlite:' . __DIR__ . '/../../database/app.sqlite');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $model = new TracteurModel($pdo);
        $model->modifier($id, $nom, $prenom, $email ,$promo) ;

        // Redirige vers la liste après insertion
        Flight::redirect('/');
    }

        public function supprimer(string $id): void
    {
        
        $pdo = new PDO('sqlite:' . __DIR__ . '/../../database/app.sqlite');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $model = new TracteurModel($pdo);
        $model->supprimer($id);

        // Redirige vers la liste après insertion
        Flight::redirect('/');
    }*/
}

