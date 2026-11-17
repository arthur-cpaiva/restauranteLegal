<?php

namespace RestauranteLegal\Models;
 
use Exception;
 
class Prato
{
 
    private int $idPrato;
    private string $nomePrato;
    private string $descricao;
    private float $preco;
    private string $tabela = "pratos";
 
    //Construtor
    public function __construct(
        int $id,
        string $nome,
        string $descricao,
        float $preco
    ) {
        //$this->idPrato = $id;
        $this->setIdPrato($id);
        //$this->nomePrato = $nome;
        $this->setnomePrato($nome);
        //$this->descricao = $descricao;
        $this->setdescricao($descricao);
        //$this->preco = $preco;
        $this->setpreco($preco);
    }
 
    //Getter
    public function getNomePrato(): string
    {
        return $this->nomePrato;
    }
 
    public function getDescricao(): string
    {
        return $this->descricao;
    }
 
    public function getPreco(): float
    {
        return $this->preco;
    }
    public function getPrecoFormatado(): string
    {
        return "R$ " . number_format($this->preco, 2);
    }
 
    public function getIdPrato(): int
    {
        return $this->idPrato;
    }
 
    //Setters
    public function setIdPrato (int $pId): void{
        $this->idPrato = $pId;
    }
    public function setNomePrato(string $pNomePrato): void
    {
        //não pode ser vazio    
        //ao menos 3 caracteres
        if ($pNomePrato == "") {
            throw new Exception("O nome do prato precisa ser preenchido");
        } else if (strlen($pNomePrato) < 3) {
            throw new Exception("O nome do prato precisa ter ao menos 03 caracteres");
        }
        $this->nomePrato = $pNomePrato;
    }
 
    public function setDescricao(string $pDescricao): void
    {
        $this->descricao = $pDescricao;
    }
 
    public function setPreco(float $pPreco): void {
        //não pode ser negativo, nem 0
        if ($pPreco <= 0) {
            throw new Exception("O valor de preço deve ser maior que zero!");
        }
        $this->preco = $pPreco;
    }
 
    public function getPratoHTML(): string
    {
        return "Id: " . $this->getIdPrato() . "<br>
             Nome do Prato: " . $this->getNomePrato() . "<br>
             Descrição: " . $this->getDescricao() . "<br>
             Preço: " . $this->getPrecoFormatado();
    }
}


