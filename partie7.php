<?php
header('Content-Type: text/plain; charset=UTF-8');
/*
 * Auteur : Mohamed Amine El Got
 * Objectif : Partie 7 - compte bancaire (code corrigé, intérêts composés, bonus CompteEpargne)
 * Date : 06/12/2026
 */

class Compte
{
    // 7.6 : protected pour que CompteEpargne puisse lire le montant
    protected float $montant;
    private float $interet;   // en pourcentage annuel

    // 7.3 : ordre cohérent avec l'énoncé : montant initial PUIS intérêt
    public function __construct(float $montantInitial, float $interet)
    {
        $this->montant = $montantInitial;
        $this->interet = $interet;
    }

    // 7.1 : l'erreur de syntaxe était "$this->montant 1 * ..." (opérateur manquant)
    // 7.2 : nouveau_montant = montant * (1 + t / 100)
    public function un_an(): void
    {
        $this->montant = $this->montant * (1 + $this->interet / 100);
    }

    public function get_montant(): float
    {
        return $this->montant;
    }

    // Bonus 7.5 : deposer() publique, estValide() privée
    public function deposer(float $somme): void
    {
        if (!$this->estValide($somme)) {
            throw new InvalidArgumentException("Montant invalide.");
        }
        $this->montant += $somme;
    }

    // Bonus 7.7 : retirer()
    public function retirer(float $somme): void
    {
        if (!$this->estValide($somme)) {
            throw new InvalidArgumentException("Le montant doit être supérieur à 0.");
        }
        if ($somme > $this->montant) {
            throw new RuntimeException("Solde insuffisant.");
        }
        $this->montant -= $somme;
    }

    private function estValide(float $somme): bool
    {
        return $somme > 0;
    }
}

// Bonus 7.6
class CompteEpargne extends Compte
{
    public function afficherSolde(): void
    {
        echo "Solde épargne : " . number_format($this->montant, 2, ',', ' ') . " DH" . PHP_EOL;
    }
}

$c1 = new Compte(montantInitial: 400, interet: 10);    // arguments nommés : pas de confusion possible
$c2 = new Compte(2500, 5);

for ($i = 1; $i <= 10; $i++) {
    $c1->un_an();
    $c2->un_an();
}

// 7.4 : affichage avec number_format
echo "Valeur du compte 1 = " . number_format($c1->get_montant(), 2, ',', ' ') . " dirhams" . PHP_EOL;   // 1 037,50
echo "Valeur du compte 2 = " . number_format($c2->get_montant(), 2, ',', ' ') . " dirhams" . PHP_EOL;   // 4 072,24

// Bonus : dépôt, retrait, compte épargne
$ep = new CompteEpargne(1000, 3);
$ep->deposer(500);
$ep->afficherSolde();
try {
    $ep->retirer(5000);
} catch (RuntimeException $e) {
    echo "Erreur : " . $e->getMessage() . PHP_EOL;
}
try {
    $ep->estValide(100);                 // privée : erreur
} catch (Error $e) {
    echo "Error : " . $e->getMessage() . PHP_EOL;
}
