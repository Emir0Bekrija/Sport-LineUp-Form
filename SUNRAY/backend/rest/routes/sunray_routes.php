<?php

require_once __DIR__ . '/../services/SunrayService.class.php';

Flight::group('/sunray', function() {

    Flight::route('GET /all', function() {
        $service = new SunrayService();
        $prices = $service->getSunrayPrices();
        Flight::json($prices);
    });

    Flight::route('GET /sunray/@id', function($id) {
        $service = new SunrayService();
        $prices = $service->getSunrayPricesById($id);
        Flight::json($prices);
    });

    Flight::route('POST /add_player', function() {
        $data = Flight::request()->data;
        $firstName = $data->firstName;
        $lastName = $data->lastName;
        $sport_id = $data->sport_id;

        $service = new SunrayService();
        $exists = $service->checkNameExists($firstName, $lastName);
        if (!$exists) {
            $newPlayerId = $service->savePlayer($firstName, $lastName, $sport_id);
            Flight::json(["message" => "Player added successfully"]);
            return;
        }
        else {
            Flight::json(["error" => "Player with the same name already exists."], 400);
            return;
        }
    });

    Flight::route('GET /sports', function() {
        $service = new SunrayService();
        $sports = $service->getSports();
        Flight::json($sports);
    });

    Flight::route('GET /players', function() {
        $service = new SunrayService();
        $players = $service->getPlayers();
        Flight::json($players);
    });

    Flight::route('GET /players_by_sport/@sport_id', function($sport_id) {
        $service = new SunrayService();
        $players = $service->getPlayersBySport($sport_id);
        Flight::json($players);
    });

    Flight::route('POST /top_players', function() {
        $data = Flight::request()->data;
        $id_1 = $data->id_1;
        $id_2 = $data->id_2;
        $id_3 = $data->id_3;
        $service = new SunrayService();
        $topPlayers = $service->getTopPlayers($id_1, $id_2, $id_3);
        Flight::json($topPlayers);
    });

    Flight::route('GET /top10_players', function() {
        $service = new SunrayService();
        $top10Players = $service->getTop10Players();
        Flight::json($top10Players);
    });

    Flight::route('GET /lineups', function() {
        $service = new SunrayService();
        $lineups = $service->getAllLineups();
        Flight::json($lineups);
    });

    Flight::route('POST /add_lineup', function() {
        $data = Flight::request()->data;
        $player_1 = $data->player_1;
        $player_2 = $data->player_2;
        $player_3 = $data->player_3;
        $sport = $data->sport;

        $service = new SunrayService();
        $service->addLineup($player_1, $player_2, $player_3, $sport);
        Flight::json(["message" => "Lineup added successfully"]);
    });

});