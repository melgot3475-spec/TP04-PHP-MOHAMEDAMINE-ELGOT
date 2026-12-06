<?php
header('Content-Type: text/plain; charset=UTF-8');
/*
 * Auteur : Mohamed Amine El Got
 * Objectif : Partie 4 - représentation textuelle avec __toString
 * Date : 06/12/2026
 */

class Personne
{
    public function __construct(
        public string $nom,
        public string $prenom,
        private string $dateNaissance
    ) {
    }

    // getAge() reste privée : elle est utilisée en interne par __toString() (4.1)
    private function getAge(): int
    {
        return (new DateTime($this->dateNaissance))->diff(new DateTime())->y;
    }

    public function __toString(): string
    {
        return "{$this->prenom} {$this->nom} ({$this->getAge()} ans)";
    }
}

$p = new Personne("Hachimi", "Sara", "2000-05-14");
echo $p . PHP_EOL;                       // Sara Hachimi (xx ans)
echo "Bonjour " . $p . PHP_EOL;
echo strtoupper($p) . PHP_EOL;

// 4.2 : __toString() qui retourne un entier ou un tableau
class TestEntier
{
    public function __toString(): string
    {
        return 42;                       // converti en "42" (mode non strict)
    }
}
echo new TestEntier() . PHP_EOL;

class TestTableau
{
    public function __toString(): string
    {
        return [];                       // TypeError
    }
}
try {
    echo new TestTableau();
} catch (TypeError $e) {
    echo "TypeError : " . $e->getMessage() . PHP_EOL;
}
