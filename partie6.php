<?php
header('Content-Type: text/plain; charset=UTF-8');
/*
 * Auteur : Mohamed Amine El Got
 * Objectif : Partie 6 - héritage (extends, parent::, final, readonly) et classe Etudiant
 * Date : 06/12/2026
 */

/* ---------- 6.1 Animal, Chien, Chat ---------- */
class Animal
{
    public function manger(): void
    {
        echo "Je mange." . PHP_EOL;
    }
}

class Chien extends Animal
{
    public function aboyer(): void
    {
        echo "Wouf !" . PHP_EOL;
    }
}

class Chat extends Animal
{
    public function miauler(): void
    {
        echo "Miaou !" . PHP_EOL;
    }
}

echo "--- 6.1 ---" . PHP_EOL;
$c = new Chien();
$c->manger();
$c->aboyer();
(new Chat())->miauler();
try {
    $c->miauler();                      // 6.1.b : Chien et Chat sont des classes sœurs
} catch (Error $e) {
    echo "Error : " . $e->getMessage() . PHP_EOL;
}

/* ---------- 6.2 parent:: et redéfinition ---------- */
class PersonneSimple
{
    public function __construct(protected string $nom)   // protected : visible dans les classes filles (6.2.b)
    {
    }

    public function presentation(): string
    {
        return "Je suis " . $this->nom;
    }
}

class EtudiantSimple extends PersonneSimple
{
    public function __construct(string $nom, private string $filiere)
    {
        parent::__construct($nom);       // 6.2.a : sans cet appel, $nom reste non initialisé
    }

    public function presentation(): string
    {
        return parent::presentation() . ", étudiant en " . $this->filiere;
    }
}

echo PHP_EOL . "--- 6.2 ---" . PHP_EOL;
echo (new EtudiantSimple("Ahmed", "Informatique"))->presentation() . PHP_EOL;

/* ---------- 6.3 final et readonly ---------- */
class Base
{
    final public function afficher(): void
    {
        echo "Méthode finale" . PHP_EOL;
    }
}

final class Outil
{
    public const VERSION = "1.0";
}

class Produit
{
    public function __construct(public readonly string $reference)
    {
    }
}

// 6.3.a : erreurs obtenues (lignes volontairement en commentaire : elles stoppent le script)
// (1) class Fille extends Base { public function afficher(): void {} }
//     -> Fatal error: Cannot override final method Base::afficher()
// (2) class SousOutil extends Outil {}
//     -> Fatal error: Class SousOutil cannot extend final class Outil
// (3) $p->reference = "REF-002";
//     -> Error: Cannot modify readonly property Produit::$reference
echo PHP_EOL . "--- 6.3 ---" . PHP_EOL;
(new Base())->afficher();
echo "Outil version " . Outil::VERSION . PHP_EOL;
$prod = new Produit("REF-001");
echo $prod->reference . PHP_EOL;
try {
    $prod->reference = "REF-002";
} catch (Error $e) {
    echo "Error : " . $e->getMessage() . PHP_EOL;
}

/* ---------- 6.4 Etudiant extends Personne ---------- */
class Personne
{
    public function __construct(
        public string $nom,
        public string $prenom,
        private string $dateNaissance,
        private string $villeNaissance,
        private string $cin
    ) {
    }

    // 6.4.a : protected (et non private) pour que Etudiant puisse l'appeler
    protected function getAge(): int
    {
        return (new DateTime($this->dateNaissance))->diff(new DateTime())->y;
    }

    public function __toString(): string
    {
        return "{$this->prenom} {$this->nom} ({$this->getAge()} ans)";
    }
}

class Etudiant extends Personne
{
    private string $cne;

    public function __construct(
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $villeNaissance,
        string $cin,
        string $cne
    ) {
        parent::__construct($nom, $prenom, $dateNaissance, $villeNaissance, $cin);
        $this->cne = $cne;
    }

    public function getCne(): string
    {
        return $this->cne;
    }

    public function estMajeur(): bool
    {
        return $this->getAge() >= 18;    // fonctionne car getAge() est protected
    }

    public function __toString(): string
    {
        // 6.4.c : on réutilise le parent (principe DRY)
        return parent::__toString() . " - CNE : " . $this->cne;
    }
}
// 6.4.b : $this->dateNaissance depuis Etudiant est impossible (attribut private de Personne)

echo PHP_EOL . "--- 6.4 ---" . PHP_EOL;
$etudiants = [];
$etudiants[] = new Etudiant("Alaoui", "Sara", "2003-02-10", "Marrakech", "EE100001", "R130000001");
$etudiants[] = new Etudiant("Idrissi", "Omar", "2002-07-21", "Casablanca", "EE100002", "R130000002");
$etudiants[] = new Etudiant("Benani", "Hind", "2004-11-05", "Rabat", "EE100003", "R130000003");
$etudiants[] = new Etudiant("Tazi", "Yassine", "2003-09-30", "Fès", "EE100004", "R130000004");
$etudiants[] = new Etudiant("Mansouri", "Noura", "2005-01-17", "Agadir", "EE100005", "R130000005");

foreach ($etudiants as $e) {
    echo $e . ($e->estMajeur() ? " [majeur]" : " [mineur]") . PHP_EOL;
}
