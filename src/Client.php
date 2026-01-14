<?php
namespace App;

use App\Utilisateur;
use App\Produit;
use App\Commande;
use App\ItemCommande;





class Client extends Utilisateur {
    private int $id;
    private array $listCommandes;
    private array $listproduits;
    private Paiement $paiement;
    

    public function ConsulterProduits():Produit {}

    public function RechercheProduit(int $id):Produit {}

    public function PasserCommande(Commande $commande):bool {}

    public function EffectuePaiement(Paiement $paiement): bool {}

    public function AjouterProduitPannier(ItemCommande $itemCommande):bool {}
  

}