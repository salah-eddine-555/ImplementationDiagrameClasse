<?php
namespace App;

use App\Client;

class Paiement {
    private int $id;
    private string $montant;
    private string $modePaiement;

    private Client $client;
}