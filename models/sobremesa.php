<?php

namespace RestauranteLegal\Models;

use Exception;

class Sobremesa
{
    private int $idSobremesa;
    private string $nomeSobremesa;
    private string $descricao;
    private float $preco;
    private string $tabela = "sobremesas";

    public function __construct(
        int $id,
        string $nome,
        string $descricao,
        float $preco

    ) {
        $this->setidSobremesa ($id);
        $this->setnomeSobremesa  ($nome);
        $this->setdescricao ($descricao);
        $this->setpreco ($preco);
    }

    //Getters

    public function getnomeSobremesa(): string
    {
        return $this->nomeSobremesa;
    }
    public function getDescricao(): string
    {
        return $this->descricao;
    }

    public function getPrecoFormatado(): string
    {
        return "R$" . number_format($this->preco, 2);
    }
    public function getIdSobremesa(): int
    {
        return $this->idSobremesa;
    }

    //Setters

    public function setIdSobremesa(int $IdSobremesa): void
    {
        $this->idSobremesa = $IdSobremesa;
    }
    public function setNomeSobremesa(string $nomeSobremesa): void
    {
        //O nome não pode ser vazio e deve possuir ao menos 3 caracteres
        if (trim($nomeSobremesa) == "") {
            throw new Exception("O nome da sobremesa não pode ser vazio.");
        } else if (strlen($nomeSobremesa) < 3) {
            throw new Exception("O nome da sobremesa deve ter ao menos 3 caracteres.");
        }
        $this->nomeSobremesa = $nomeSobremesa;
    }

    public function setDescricao(string $Descricao): void
    {

        $this->descricao = $Descricao;
    }

    public function setPreco(float $Preco): void
    {
        //Impede que o usuário insira um texto como parâmetro do preço
        if (!is_numeric($Preco)) {
            throw new Exception("O preço deve ser um valor numérico válido. Textos não são permitidos.");
        }

        $this->preco = $Preco;
    }

    public function getSobremesaHTML(): string
    {
        return "Id: " . $this->getIdSobremesa() . "<br>
            Nome: " . $this->getnomeSobremesa() . "<br>
            Descrição: " . $this->getDescricao() . "<br>
            Preço: " . $this->getPrecoFormatado() . "<br>";
    }
}
