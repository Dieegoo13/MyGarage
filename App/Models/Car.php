<?php

namespace App\Models;

use Config\Database;
use PDO;

class Car
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function create($modelo, $marca, $ano)
    {

        $query = "INSERT INTO tb_cars (modelo, marca, ano) 
                    VALUES (:modelo, :marca, :ano)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':modelo', $modelo);
        $stmt->bindValue(':marca', $marca);
        $stmt->bindValue(':ano', $ano);
        return $stmt->execute();
    }

    public function getAll()
    {

        $query = "SELECT * FROM tb_cars ORDER BY id ASC";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM tb_cars WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $modelo, $marca, $ano)
    {
        $query = "UPDATE tb_cars
                SET modelo = :modelo, marca = :marca, ano = :ano
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':modelo', $modelo);
        $stmt->bindValue(':marca', $marca);
        $stmt->bindValue(':ano', $ano);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete($id){

        $query = "DELETE FROM tb_cars WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    } 

}
