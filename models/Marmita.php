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
   ) {
      $this->setidMarmita($id);
      $this->setpratoMarmita($prato);
      $this->setpreco($preco);
      $this->setValidade($validade);
   }

   //Getters

   public function getIdMarmita(): int
   {
      return $this->idMarmita;
   }

   public function getPratoMarmita(): string
   {
      return $this->pratoMarmita;
   }

   public function getPreco(): float
   {
     return $this->preco;
   }

   public function getValidade(): datetime
   {
      return $this->validade;
   }

   //Setters

   public function setIdMarmita(int $IdMarmita): void
   {
      $this->idMarmita = $IdMarmita;
   }
   public function setpratoMarmita(string $pratoMarmita): void
   {
      //O nome não pode ser vazio e deve possuir ao menos 3 caracteres
      if (trim($pratoMarmita) == "") {
         throw new Exception("O nome do prato não pode ser vazio.");
      } else if (strlen($pratoMarmita) < 3) {
         throw new Exception("O nome do prato deve ter ao menos 3 caracteres.");
      }
      $this->pratoMarmita = $pratoMarmita;
   }

   public function setPreco(float $Preco): void
   {
      //Impede que o usuário insira um texto como parâmetro do preço
      if (!is_numeric($Preco)) {
         throw new Exception("O preço deve ser um valor numérico válido. Textos não são permitidos.");
      }

      $this->preco = $Preco;
   }
   public function setValidade(DateTime $validade): void //ao inserir algo que tenha data de validade, é necessário criar a function com void, que não retornará nenhum valor, apenas fará uma consulta
   {
      $this->validade = $validade;
   }

   public function verificarValidade(): bool //a function com bool, fará a verificação da validade
   {
      $dataAtual = new DateTime('today');

      if ($this->validade < $dataAtual) {
         return true;
      } else {
         return false;
      }
   }

   public function getMarmitaHTML(): string
   {
      return "Id: " . $this->getIdMarmita() . "<br>
            Prato: " . $this->getPratoMarmita() . "<br>
            Preço: " . $this->getPreco() . "<br>
            Validade: " . $this->getValidade()->format('y/m/d') . "<br>
            Vencido: " . $this->verificarValidade() ;
   }
}
