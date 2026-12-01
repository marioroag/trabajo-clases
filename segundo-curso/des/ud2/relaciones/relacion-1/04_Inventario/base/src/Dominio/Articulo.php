<?php
namespace App\Dominio;

use App\Excepciones\StockInsuficienteException;

class Articulo
{
    public function __construct(private string $codigo, private string $nombre, private int $stock = 0)
    {
        if ($codigo === '' || $nombre === '' || $stock < 0) {
            throw new \InvalidArgumentException('Datos inválidos');
        }

    }


    public function retirarStock(int $cantidad): int
    {
        if ($cantidad <= 0) {
            throw new \InvalidArgumentException('Cantidad positiva requerida');
        }
        if ($cantidad > $this->stock) {
            throw new StockInsuficienteException('Stock insuficiente');
        }

        return $this->stock -= $cantidad;
    }
}