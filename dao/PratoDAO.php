<?php

namespace RestauranteLegal\DAO; // dao= Data Access Object

use PDO;

class PratoDAO
{
    private ?PDO $db;

    private string $tabela = "pratos";

    public function __construct(PDO|string $conexao)
    {
        $this->db = $conexao;

    }


    //Metodos da API

    public function getall()
    {

        $query = "SELECT idPrato, nomePrato, descricao, preco FROM " . $this->tabela;

        $stmt = $this->db->prepare($query);

        $stmt->execute();

        return $stmt;
    }
}
