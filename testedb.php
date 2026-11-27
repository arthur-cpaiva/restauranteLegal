<?php

require __DIR__ . "/config/Database.php";
require __DIR__ . "/models/Prato.php";
require __DIR__ . "/models/Bebida.php";
require __DIR__ . "/models/sobremesa.php";
require __DIR__ . "/models/marmita.php";


use RestauranteLegal\Config\Database;
use RestauranteLegal\Models\Prato;
use RestauranteLegal\Models\Bebida;
use RestauranteLegal\Models\Sobremesa;
use RestauranteLegal\Models\Marmita;

$meuBancoDeDados = new Database();
$minhaConexao = $meuBancoDeDados->conectar();



if (is_string($minhaConexao)) {
    echo $minhaConexao;
} else {
    //echo "Conectou! <br>";
}


$meuPrato = new Prato(1, "Feijoada", "Deliciosa Feijoada", 45.99);

echo $meuPrato->getPratoHTML();
echo "<br><br>";

//$minhaBebida = new Bebida();
//echo $minhaBebida -> getBebidaHTML();

echo "Bebida <br>";
$minhaBebida = new Bebida(1, "Coca-Cola", 350, 0, 5.99);
echo $minhaBebida->getBebidaHTML();
echo "<br><br>";

echo "Sobremesa <br>";
$minhaSobremesa = new Sobremesa(1, "Pudim de Leite Condensado", "Tradicional pudim cremoso com calda de caramelo artesanal", 14.90);
echo $minhaSobremesa->getSobremesaHTML();
echo "<br>";

echo "=====Segundo Prato===== <br>";

try {
    $meuSegundoPrato = new Prato(2, "Lasanha", "Deliciosa lasanha à bolonhesa", 55.90);
    echo $meuSegundoPrato->getPratoHTML();
} catch (\Throwable $th) {
    echo $th->getMessage();
}

echo "<br> ======Segunda Bebida===== <br>";
try {
    $minhaSegundaBebida = new Bebida(2, "Guaraná", 350, 0, 5.99);
    echo $minhaSegundaBebida->getBebidaHTML();
} catch (\Throwable $th) {
    echo $th->getMessage();
}

echo "<br>======Segunda Sobremesa====== <br>";
try {
    $minhaSegundaSobremesa = new Sobremesa(2, "Petit Gateau", "Delicoso petit gateau com chocolate Suíço", 15.90);
    echo $minhaSegundaSobremesa->getSobremesaHTML();
} catch (\Throwable $th) {
    echo $th->getMessage();
}

echo "<br>====== Marmita ======</br>";
try {
    $minhaMarmita = new Marmita (1, "Frango a Parmegiana com fritas", 24.90, new Datetime ("2026-11-27")); //sempre inserir "new datetime" ao incluir uma data na tabela
    echo $minhaMarmita->getMarmitaHTML();
} catch (\Throwable $th) {
    echo $th->getMessage();
}
