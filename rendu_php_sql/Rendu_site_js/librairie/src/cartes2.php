<?php
require_once '../vendor/autoload.php';
use GuzzleHttp\Client;

$client = new Client();

try {
    $response = $client->request('GET', 'https://api.justtcg.com/v1/cards', [
        'headers' => ['x-api-key' => 'tcg_5fa8eb11a7d24e658060c964f2d014c4'],
        'query'   => ['game' => 'riftbound-league-of-legends-trading-card-game']
    ]);
    $cards = json_decode($response->getBody(), true);
    header('Content-type: application/json');
    echo json_encode($cards);
} catch (Exception $e) {
    echo json_encode(['error' => 'Erreur lors de la récupération des données.']);
}
?>