<?php

require_once __DIR__ . "/../config.php";


class BaseDao {
    protected $connection;
    private $table;


    public function __construct($table) {
        $this->table = $table;
        try {
            $this->connection = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";port=" . DB_PORT,
                DB_USER,
                DB_PASSWORD, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e){
            throw $e;
        }
    }

    protected function query_without_param($query) {
        $statement = $this->connection->prepare($query);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    protected function query($query, $params) {
        $statement = $this->connection->prepare($query);
        $statement->execute($params);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }


    protected function query_unique($query, $params) {
        $results = $this->query($query, $params);
        return reset($results);
    }

    protected function execute($query, $params) {
        $prepared_statement = $this->connection->prepare($query);
        if ($params) {
        foreach ($params as $key => $param) {
            $prepared_statement->bindValue($key, $param);
        }
        }
        $prepared_statement->execute();
        return $prepared_statement;
    }

    public function insert($table, $entity) {
        $query = "INSERT INTO {$table} (";
        // INSERT INTO patients (
        foreach ($entity as $column => $value) {
        $query .= $column . ", ";
        }
        // INSERT INTO patients (username, email, 
        $query = substr($query, 0, -2);
        // INSERT INTO patients (username, email
        $query .= ") VALUES (";
        // INSERT INTO patients (first_name, last_name) VALUES (
        foreach ($entity as $column => $value) {
        $query .= ":" . $column . ", ";
        }
        // INSERT INTO patients (first_name, last_name) VALUES (:first_name, :last_name, 
        $query = substr($query, 0, -2);
        // INSERT INTO patients (first_name, last_name) VALUES (:first_name, :last_name
        $query .= ")";
        // INSERT INTO patients (first_name, last_name) VALUES (:first_name, :last_name)

        $statement = $this->connection->prepare($query);
        $statement->execute($entity); // SQL injection prevention
        $entity['id'] = $this->connection->lastInsertId();
        return $entity;
    }

    public function update($table, $entity, $conditions) {
        $query = "UPDATE {$table} SET ";

        // Dynamically create the SET part of the query
        foreach ($entity as $column => $value) {
            $query .= $column . " = :" . $column . ", ";
        }
        $query = substr($query, 0, -2); // Remove trailing comma

        // Dynamically create the WHERE part of the query
        $query .= " WHERE ";
        foreach ($conditions as $column => $value) {
            $query .= $column . " = :cond_" . $column . " AND ";
        }
        $query = substr($query, 0, -5); // Remove trailing AND

        // Prepare and execute the query
        $statement = $this->connection->prepare($query);

        // Merge entity and conditions for parameter binding
        $parameters = array_merge($entity, array_combine(
            array_map(function($key) { return 'cond_' . $key; }, array_keys($conditions)),
            array_values($conditions)
        ));

        $statement->execute($parameters);

        return $statement->rowCount(); // Return the number of affected rows
    }



}