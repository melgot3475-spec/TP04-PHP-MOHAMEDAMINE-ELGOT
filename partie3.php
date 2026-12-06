<?php
header('Content-Type: text/plain; charset=UTF-8');
/*
 * Auteur : Mohamed Amine El Got
 * Objectif : Partie 3 - surcharge de propriétés (__get, __set, __isset, __unset)
 * Date : 06/12/2026
 */

class Personne
{
    private string $nom = "";
    private string $prenom = "";
    private string $dateNaissance = "";

    public function __set(string $name, mixed $value): void
    {
        // N'autoriser que les propriétés existantes (liste blanche)
        if (!property_exists($this, $name)) {
            echo "Propriété $name inexistante" . PHP_EOL;
            return;
        }
        // 3.4 : validation du nom
        if ($name === "nom" && strlen(trim((string) $value)) < 2) {
            throw new InvalidArgumentException("Le nom doit contenir au moins 2 caractères.");
        }
        $this->$name = (string) $value;
    }

    public function __get(string $name): mixed
    {
        return property_exists($this, $name) ? $this->$name : null;
    }

    public function __isset(string $name): bool
    {
        return property_exists($this, $name) && $this->$name !== "";
    }

    public function __unset(string $name): void
    {
        if (property_exists($this, $name)) {
            $this->$name = "";
        }
    }
}

$p = new Personne();
$p->nom = "Alaoui";                 // -> __set
echo $p->nom . PHP_EOL;             // -> __get
var_dump(isset($p->nom));           // -> __isset : true
unset($p->nom);                     // -> __unset
var_dump(isset($p->nom));           // false
$p->telephone = "0600000000";       // propriété inexistante : message affiché par __set

// 3.4 : validation
try {
    $p->nom = "A";
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage() . PHP_EOL;
}

// 3.2 : sans __set, "$p->nom = 'X'" sur une propriété privée donnerait :
//   Error : Cannot access private property Personne::$nom
// Avec __set, PHP appelle __set("nom", "X") à la place : c'est nous qui décidons.
