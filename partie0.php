<?php
header('Content-Type: text/plain; charset=UTF-8');
/*
 * Auteur : Mohamed Amine El Got
 * Objectif : Partie 0 - première classe, objets, $this (exercices 0.1 à 0.3)
 * Date : 06/12/2026
 */

class Voiture
{
    public string $marque = "";
    public string $couleur = "";

    public function setMarque(string $m): void
    {
        $this->marque = $m;      // $this = l'objet qui appelle la méthode
    }

    // 0.2 : setter de la couleur
    public function setCouleur(string $c): void
    {
        $this->couleur = $c;
    }

    // 0.2 : afficher() montre aussi la couleur
    public function afficher(): void
    {
        echo "Marque : " . $this->marque . " | Couleur : " . $this->couleur . PHP_EOL;
    }
}

$v1 = new Voiture();
$v1->setMarque("Toyota");
$v1->setCouleur("Blanche");
$v1->afficher();

// 0.1 : second objet
$v2 = new Voiture();
$v2->setMarque("Renault");
$v2->setCouleur("Rouge");
$v2->afficher();

// 0.3 : modifier $v2 ne change pas $v1 -> chaque objet a sa propre copie des propriétés
$v2->setMarque("Peugeot");
echo "v1 : {$v1->marque} / v2 : {$v2->marque}" . PHP_EOL;
