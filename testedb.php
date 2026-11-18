<?php

require __DIR__ . "/config/Database.php";
require __DIR__ . "/models/Prato.php";
require __DIR__ . "/models/Bebida.php";
require __DIR__ . "/models/sobremesa.php";


use RestauranteLegal\Config\Database;
use RestauranteLegal\Models\Prato;
use RestauranteLegal\Models\Bebida;
use RestauranteLegal\Models\Sobremesa;

$meuBancoDeDados = new Database();
$minhaConexao = $meuBancoDeDados->conectar();


if (is_string($meuBancoDeDados)) {
    echo $minhaConexao;
} else {
}


$meuPrato = new Prato(1, "Feijoada", "Deliciosa Feijoada", 45.99);

echo $meuPrato->getPratoHTML();
echo "<br>";

// $minhaBebida = new Bebida().
// echo minhaBebida -> getBebidaHTML();

echo "Bebida <br>";
$minhaBebida = new Bebida(1, "Coca-Cola", "350ml", 0, 5.99);
echo $minhaBebida->getBebidaHTML();

echo "Sobremesa <br>";
$minhaSobremesa = new Sobremesa(1, "Pudim de Leite Condensado", "Tradicional pudim cremoso com calda de caramelo artesanal", 14.90);
echo $minhaSobremesa->getSobremesaHTML();

echo "=====Segundo Prato===== <br>";

try {
    $meuSegundoPrato = new Prato(2, "Lasanha", "Deliciosa lasanha à bolonhesa", 55.90);
    echo $meuSegundoPrato->getPratoHTML();
} catch (\Throwable $th) {
    echo $th->getMessage();
}

try {
    $minhaSegundaBebida = new Bebida(2, "Guaraná", "350ml", 0, 5.99);
    echo $minhaSegundaBebida->getBebidaHTML();
} catch (\Throwable $th) {
    echo $th->getMessage();
}
