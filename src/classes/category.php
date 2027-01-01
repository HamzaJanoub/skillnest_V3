<?php

// class Category{
// public $id;
// public $name;
// public $description;

// public function __construct($id,$name,$description){
//     $this->id = $id;
//     $this->name = $name;
//     $this->description = $description;
// }
// }



class Category{
private $id;
private $name;
private $description;

public function __construct($id,$name,$description){
    $this->id = $id;
    $this->name = $name;
    $this->description = $description;
}
public function getID():int {
    return $this->id;
}
public function getName():string{
    return $this->name;
}
public function getDescription():string{
    return $this->description;
}
}






class Courses {

    private $cours_id;
    private $titre;
    private $cours_description;
    private $formateur;
    private $niveau;
    private $langue;
    private $duree_heure;
    private $prix;
    private $note_cours;
    private $nombre_inscrit;
    private $etat;
    private $date_publication;
    private $categorie_id;

    public function __construct($cours_id, $titre, $cours_description, $formateur, $niveau, $langue, $duree_heure, $prix, $note_cours, $nombre_inscrit, $etat, $date_publication, $categorie_id) {

        $this->cours_id = $cours_id;
        $this->titre = $titre;
        $this->cours_description = $cours_description;
        $this->formateur = $formateur;
        $this->niveau = $niveau;
        $this->langue = $langue;
        $this->duree_heure = $duree_heure;
        $this->prix = $prix;
        $this->note_cours = $note_cours;
        $this->nombre_inscrit = $nombre_inscrit;
        $this->etat = $etat;
        $this->date_publication = $date_publication;
        $this->categorie_id = $categorie_id;
    }

    public function getId(): int {
        return $this->cours_id;
    }

    public function getTitle(): string {
        return $this->titre;
    }

    public function getDescription(): string {
        return $this->cours_description;
    }

    public function getFormateur(): string {
        return $this->formateur;
    }

    public function getNiveau(): string {
        return $this->niveau;
    }

    public function getLangue(): string {
        return $this->langue;
    }

    public function getDuree(): float {
        return $this->duree_heure;
    }

    public function getPrix(): float {
        return $this->prix;
    }

    public function getNoteCours(): float {
        return $this->note_cours;
    }

    public function getNombreInscrits(): int {
        return $this->nombre_inscrit;
    }

    public function getEtat(): string {
        return $this->etat;
    }

    public function getDatePublication(): string {
        return $this->date_publication;
    }

    public function getCategorieId(): int {
        return $this->categorie_id;
    }

    public function estGratuit(): bool {
        return $this->prix == 0;
    }

    public function getPrixAffiche(): string {

        if ($this->estGratuit()) {
            return 'Cours gratuit';
        }

        return number_format($this->prix, 2, '.', '') . ' DH';
    }
}
