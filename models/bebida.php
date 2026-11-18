<?php

namespace RestauranteLegal\Models;

use Exception;

class Bebida
{
    private int $idBebida;
    private string $nomeBebida;
    private string $volume;
    private bool $alcoolico = false;
    private float $preco;
    private string $tabela = "bebidas";

    public function __construct(
        int $id,
        string $nome,
        string $volume,
        bool $alcoolico,
        float $preco

    ) {
        $this->setIdBebida($id);
        $this->setnomeBebida($nome);
        $this->setvolume($volume);
        $this->setalcoolico($alcoolico);
        $this->setpreco($preco);
    }

    public function getnomeBebida(): string
    {
        return $this->nomeBebida;
    }
    public function getVolume(): string
    {
        return $this->volume;
    }
    public function getAlcoolico(): string
    {
        return $this->alcoolico ? "Sim" : "Não";
    }

    public function getPrecoFormatado(): string
    {
        return "R$" . number_format($this->preco, 2);
    }
    public function getIdBebida(): int
    {
        return $this->idBebida;
    }

    //Setters
    public function setIdBebida(int $pId): void
    {
        $this->idBebida = $pId;
    }
    public function setNomeBebida(string $pNomeBebida): void
    {
        //não pode ser vazio    
        //ao menos 3 caracteres
        if ($pNomeBebida == "") {
            throw new Exception("O nome do prato precisa ser preenchido");
        } else if (strlen($pNomeBebida) < 3) {
            throw new Exception("O nome do prato precisa ter ao menos 03 caracteres");
        }
        $this->nomeBebida = $pNomeBebida;
    }

    public function setVolume(string $pVolume): void
    {
        //O volume da bebida deve ser maior que 200
        if ($pVolume(strlen($pVolume) > 200)) {
            throw new Exception("O Volume da bebida precisa ser maior que 200 ml");
        }
        $this->volume = $pVolume;
    }

    public function setAlcoolico(bool $pAlcoolico): bool
    {
        //O valor de alcoolico deve ser TRUE ou FALSE
        if ($pAlcoolico == "Sim") {
            return TRUE;
        }
        return FALSE;
    }

    public function setPreco(float $pPreco): void
    {
        //não pode ser negativo, nem 0
        if ($pPreco <= 0) {
            throw new Exception("O valor de preço deve ser maior que zero!");
        }
        $this->preco = $pPreco;
    }

    public function getbebidaHTML(): string
    {
        return "Id: " . $this->getIdBebida() . "<br>
             Nome da Bebida: " . $this->getNomeBebida() . "<br>
             Volume: " . $this->getVolume() . "<br>
             Alcoolico: " . $this->getAlcoolico() . "<br>
             Preço: " . $this->getPrecoFormatado();
             }
    }