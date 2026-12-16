<?php
namespace App\Models;


use PDO;

/** Accès à la table tracteur : tout le SQL est ici. */
class TracteurModel
{
    public function __construct(private PDO $db) {}



    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM intervention')->fetchAll();
    }


    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM tracteur WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }


    public function ajouter(string $nom, string $prenom, string $email, string $promo ): void
    {
        $stmt = $this->db->prepare('INSERT INTO tracteur (nom, prenom, email , promo) VALUES (:nom, :prenom, :email, :promo)');
        $stmt->execute([
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':email'    => $email,
            ':promo' => $promo,
        ]);
    }

    public function ajouterIntervention(int $id_chauffeur, int $id_tracteur, string $parcelle,int $ha, string $date_debut,String $date_fin, int $recette, int $gasoil ): void
    {
        $stmt = $this->db->prepare('INSERT INTO intervention (id_chauffeur, id_tracteur, parcelle , hectare, date_debut, date_fin,recette,gasoille) VALUES (:id_chauffeur, :id_tracteur, :parcelle , :ha,strftime("%d/%m/%Y",:date_debut),strftime("%d/%m/%Y",:date_fin), :recette, :gasoille)');
        $stmt->execute([
            ':id_chauffeur'=> $id_chauffeur, 
            ':id_tracteur'=> $id_tracteur, 
            ':parcelle '=> $parcelle, 
            ':ha'=> $ha, 
            ':date_debut'=> $date_debut, 
            ':date_fin'=> $date_fin, 
            ':recette'=> $recette, 
            ':gasoille'=> $gasoil

        ]);
    }

    public function modifier(string $id, string $nom, string $prenom, string $email, string $promo ): void
    {
        $stmt = $this->db->prepare('UPDATE tracteur SET nom=:nom, prenom=:prenom, email=:email , promo=:promo WHERE id=:id');
        $stmt->execute([
            ':id'    => $id,
            ':nom'    => $nom,
            ':prenom' => $prenom,
            ':email'    => $email,
            ':promo' => $promo,
        ]);
    }

    public function supprimer(string $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM tracteur  WHERE id=:id');
        $stmt->execute([
            ':id'    => $id,
        ]);
    }
}
