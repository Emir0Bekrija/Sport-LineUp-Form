<?php

require_once __DIR__ . "/BaseDao.class.php";

class SunrayDao extends BaseDao {
    public function __construct() {
        parent::__construct("prices");
    }

    public function fetchSunrayPrices() {
        return $this->query("SELECT * FROM prices",[]);
    }

    public function getAllSunrayPrices($id) {
        return $this->query("SELECT * FROM prices WHERE supplier = :id", [ ":id" => $id ]);
    }

    public function checkNameExists($firstName, $lastName){
        $result = $this->query("SELECT COUNT(*) as count FROM players WHERE firstName = :first_name AND lastName = :last_name", [
            ":first_name" => $firstName,
            ":last_name" => $lastName
        ]);
        return $result[0]['count'] > 0;
    }

    public function savePlayer($firstName, $lastName, $sport_id){
        $this->execute("INSERT INTO players (firstName, lastName/*, sport*/, timesSelected) VALUES (:first_name, :last_name/*, :sport_id*/, 0)", [
            ":first_name" => $firstName,
            ":last_name" => $lastName/*,
            ":sport_id" => $sport_id*/
        ]);
    }

    public function getSports(){
        return $this->query("SELECT * FROM sport", []);
    }

    public function getPlayers(){
        return $this->query("SELECT idplayers, CONCAT(firstName, ' ', lastName) as name 
        FROM players
        ORDER BY name asc", []);
    }

    public function getPlayersBySport($sport_id){
        return $this->query("SELECT idplayers, CONCAT(firstName, ' ', lastName) as name FROM players WHERE sport = :sport_id", [
            ":sport_id" => $sport_id
        ]);
    }

    public function getTopPlayers($id_1,$id_2,$id_3){
        return $this->query("SELECT firstName, lastName, timesSelected 
        FROM players 
        WHERE idplayers IN (:id_1, :id_2, :id_3)
        ORDER BY timesSelected DESC", [
            ":id_1" => $id_1,
            ":id_2" => $id_2,
            ":id_3" => $id_3
        ]);
    }

    public function getTop10Players(){
        return $this->query("SELECT firstName, lastName, timesSelected 
        FROM players 
        ORDER BY timesSelected DESC
        LIMIT 10", []);
    }

    public function getAllLineups(){
        return $this->query("SELECT
                        CONCAT(p1.firstName, ' ', p1.lastName) AS player_1,
                        CONCAT(p2.firstName, ' ', p2.lastName) AS player_2,
                        CONCAT(p3.firstName, ' ', p3.lastName) AS player_3,
                        s.sport AS lineup_sport
                        FROM sunray.all_lineups al
                        JOIN players p1 ON p1.idplayers = al.player_1
                        JOIN players p2 ON p2.idplayers = al.player_2
                        JOIN players p3 ON p3.idplayers = al.player_3
                        JOIN sport s ON s.idsport = al.sport;", []);
    }

    public function addLineup($player_1, $player_2, $player_3, $sport){
        $this->execute("INSERT INTO all_lineups (player_1, player_2, player_3, sport) 
        VALUES (:player_1, :player_2, :player_3, :sport)", [
            ":player_1" => $player_1,
            ":player_2" => $player_2,
            ":player_3" => $player_3,
            ":sport" => $sport
        ]);
    }
}