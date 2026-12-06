<?php
header('Content-Type: text/plain; charset=UTF-8');
/*
 * Auteur : Mohamed Amine El Got
 * Objectif : Partie 1 - visibilité et encapsulation (classe Personne, exercices 1.1 à 1.4)
 * Date : 06/12/2026
 */

class Personne
{
    // ----- Attributs publics -----
    public string $nom;
    public string $prenom;

    // ----- Attributs privés -----
    private string $dateNaissance;   // format "AAAA-MM-JJ"
    private string $villeNaissance;
    private string $cin;             // 1.4 : essayer "protected" ne change rien depuis l'extérieur

    public function __construct(
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $villeNaissance,
        string $cin
    ) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->villeNaissance = $villeNaissance;
        $this->cin = $cin;
    }

    public function getName(): string
    {
        return $this->prenom . " " . $this->nom;
    }

    private function getAge(): int
    {
        $naissance = new DateTime($this->dateNaissance);
        $aujourdhui = new DateTime();
        return $naissance->diff($aujourdhui)->y;
    }
}

$p = new Personne("Hachimi", "Sara", "2000-05-14", "Marrakech", "EE123456");

echo $p->getName() . PHP_EOL;   // Sara Hachimi
echo $p->nom . PHP_EOL;         // Hachimi

// 1.1 Expérimentation : chaque ligne provoque une Error (attrapée ici pour afficher le message)
$essais = [
    'echo $p->cin;'           => fn() => $p->cin,
    'echo $p->dateNaissance;' => fn() => $p->dateNaissance,
    'echo $p->getAge();'      => fn() => $p->getAge(),
];
foreach ($essais as $code => $test) {
    try {
        $test();
    } catch (Error $e) {
        echo "$code => " . $e->getMessage() . PHP_EOL;
    }
}
