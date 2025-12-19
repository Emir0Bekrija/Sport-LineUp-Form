<?php

require_once __DIR__ . "/../dao/SunrayDao.class.php";

class SunrayService {
    private $sunray_dao;

    public function __construct() {
        $this->sunray_dao = new SunrayDao();
    }

    public function getSunrayPrices() {
        return $this->sunray_dao->fetchSunrayPrices();
    }

    public function getSunrayPricesById($id) {
        return $this->sunray_dao->getAllSunrayPrices($id);
    }

    public function checkNameExists($firstName, $lastName){
        return $this->sunray_dao->checkNameExists($firstName, $lastName);
    }

    public function savePlayer($firstName, $lastName, $sport_id) {
        return $this->sunray_dao->savePlayer($firstName, $lastName, $sport_id);
    }

    public function getSports() {
        return $this->sunray_dao->getSports();
    }

    public function getPlayers() {
        return $this->sunray_dao->getPlayers();
    }

    public function getPlayersBySport($sport_id) {
        return $this->sunray_dao->getPlayersBySport($sport_id);
    }

    public function getTopPlayers($id_1, $id_2, $id_3) {
        return $this->sunray_dao->getTopPlayers($id_1, $id_2, $id_3);
    }

    public function getTop10Players() {
        return $this->sunray_dao->getTop10Players();
    }

    public function getAllLineups() {
        return $this->sunray_dao->getAllLineups();
    }

    public function addLineup($player_1, $player_2, $player_3, $sport) {
        return $this->sunray_dao->addLineup($player_1, $player_2, $player_3, $sport);
    }
}