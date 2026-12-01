<?php
require_once __DIR__ . '/src/Excepciones/StockInsuficienteException.php';
require_once __DIR__ . '/src/Dominio/Articulo.php';
use App\Dominio\Articulo;
use App\Excepciones\StockInsuficienteException;
try {
    $articulo = new Articulo('A01', 'Cuaderno', 4);
    $articulo->retirarStock(5);
} catch (\InvalidArgumentException $e) {
    echo $e->getMessage() . "<br>";
} catch(StockInsuficienteException $e){
    echo $e->mensajePersonalizado();
}
