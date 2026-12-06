<?php
header('Content-Type: text/plain; charset=UTF-8');
/*
 * Auteur : Mohamed Amine El Got
 * Objectif : Partie 2 - constructeurs (valeurs par défaut, promotion) et destructeur
 * Date : 06/12/2026
 */

/* ---------- 2.1 Constructeur avec valeurs par défaut ---------- */
class Voiture
{
    // 2.1.b : promotion de propriétés (déclaration + initialisation dans la signature)
    public function __construct(
        public string $couleur = "Blanche",
        public int $vitesse = 0
    ) {
    }

    public function afficher(): void
    {
        echo "Couleur : {$this->couleur} | Vitesse : {$this->vitesse} km/h" . PHP_EOL;
    }
}

echo "--- 2.1 ---" . PHP_EOL;
(new Voiture())->afficher();               // valeurs par défaut
(new Voiture("Rouge", 50))->afficher();    // valeurs personnalisées
(new Voiture("Noire"))->afficher();        // 2.1.a : vitesse = 0
(new Voiture(120))->afficher();            // 2.1.a : 120 converti en "120" (pas strict_types)
try {
    new Voiture("Rouge", "abc");
} catch (TypeError $e) {
    echo "TypeError : " . $e->getMessage() . PHP_EOL;
}

/* ---------- 2.2 Le piège des deux constructeurs ---------- */
// 2.2.a : écrire deux __construct() dans la même classe provoque :
//   Fatal error: Cannot redeclare Personne::__construct()
// PHP ne supporte pas la surcharge de méthodes.
//
// 2.2.b : solution = un seul constructeur avec valeurs par défaut.
class Personne
{
    public function __construct(
        public string $nom = "",
        public string $prenom = ""
    ) {
        echo "Création " . __CLASS__ . PHP_EOL;
    }

    // 2.2.c (bonus) : méthode statique de fabrique (named constructor)
    public static function depuisTableau(array $data): self
    {
        return new self($data['nom'] ?? "", $data['prenom'] ?? "");
    }

    // 2.3.d : destructeur
    public function __destruct()
    {
        echo "Détruire " . __CLASS__ . PHP_EOL;
    }
}

echo PHP_EOL . "--- 2.2 ---" . PHP_EOL;
$vide = new Personne();
$p = new Personne("Alaoui", "Sara");
$f = Personne::depuisTableau(['nom' => 'Idrissi', 'prenom' => 'Omar']);
echo $f->prenom . " " . $f->nom . PHP_EOL;
unset($vide, $p, $f);

/* ---------- 2.3 Le destructeur ---------- */
class VoitureTracee
{
    public function __construct(public string $couleur)
    {
        echo "Voiture {$this->couleur} créée." . PHP_EOL;
    }

    public function __destruct()
    {
        echo "Voiture {$this->couleur} détruite." . PHP_EOL;
    }
}

echo PHP_EOL . "--- 2.3.a (avec unset) ---" . PHP_EOL;
$maVoiture = new VoitureTracee("Blanche");
unset($maVoiture);                      // appelle __destruct()
echo "Fin du script." . PHP_EOL;

// 2.3.b : sans unset, la destruction a lieu à la fin du script (après "Fin du script.")
// 2.3.c : deux objets $a et $b détruits à l'arrêt du script (observer l'ordre ci-dessous)
echo PHP_EOL . "--- 2.3.b/c (sans unset, à la fin du script) ---" . PHP_EOL;
$a = new VoitureTracee("A");
$b = new VoitureTracee("B");
echo "Dernière ligne du script." . PHP_EOL;
