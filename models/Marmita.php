<?php

namespace RestauranteLegal\Models;

use DateTime;
use Exception;

class Marmita
{
 private int $idMarmita;
 private string $pratoMarmita;
 private float $preco;
 private DateTime $validade;
 private string $tabela = "marmitas";

 public function __construct(
 
    int $id,
    string $prato,
    float $preco,
    datetime $validade
 ){
        $this->setidMarmita ($id);
        $this->setpratoMarmita ($prato);
        $this->setpreco ($preco);
        $this->setValidade ($validade);
 }
 
 //Getters

 public function getIdMarmita(): int
 {
    return $this ->idMarmita;
 }

 public function getPratoMarmita(): string
 {
    return $this ->pratoMarmita;
 }

 public function getPreco(): float
 {
    return "R$" . number_format($this->preco, 2);
 }

 public function getValidade(): DateTime
 {
    return $this ->validade;
 }














 }





























