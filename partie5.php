<?php
header('Content-Type: text/plain; charset=UTF-8');
/*
 * Auteur : Mohamed Amine El Got
 * Objectif : Partie 5 - sérialisation (__serialize / __unserialize) et sécurité
 * Date : 06/12/2026
 */

class Utilisateur
{
    public string $nom;
    public int $age;
    private string $motDePasse;

    public function __construct(string $nom, int $age, string $motDePasse)
    {
        $this->nom = $nom;
        $this->age = $age;
        $this->motDePasse = $motDePasse;
    }

    public function __serialize(): array
    {
        return [
            'nom' => $this->nom,
            'age' => $this->age,
            // $motDePasse est volontairement exclu pour des raisons de sécurité
        ];
    }

    public function __unserialize(array $data): void
    {
        $this->nom = $data['nom'];
        $this->age = $data['age'];
        $this->motDePasse = "";          // à réinitialiser
    }
}

$u = new Utilisateur("Alice", 25, "secret123");
$serialise = serialize($u);
echo "Sérialisé : $serialise" . PHP_EOL;     // 5.1 : pas de mot de passe
$restaure = unserialize($serialise);
var_dump($restaure);                          // 5.3 : motDePasse = ""

// 5.2 : même classe SANS __serialize() -> le mot de passe fuit
class UtilisateurNaif
{
    public function __construct(
        public string $nom,
        private string $motDePasse
    ) {
    }
}
$naif = serialize(new UtilisateurNaif("Alice", "secret123"));
echo "Sans __serialize : " . str_replace("\0", "*", $naif) . PHP_EOL;

// 5.4 : ne jamais appeler unserialize() sur des données utilisateur (PHP Object Injection).
// Alternatives : json_encode()/json_decode(), ou unserialize($s, ['allowed_classes' => false]).
$json = json_encode(['nom' => 'Alice', 'age' => 25]);
echo "JSON : $json" . PHP_EOL;
var_dump(json_decode($json, true));
