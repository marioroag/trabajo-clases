<?php
declare(strict_types=1);

class EquipoRepositorio
{
    public function __construct(private PDO $pdo)
    {
    }

    public function listar(): array
    {
        return $this->pdo
            ->query('SELECT id, nombre, unidades FROM equipo ORDER BY id DESC')
            ->fetchAll();
    }

    public function crear(string $nombre, int $unidades): void
    {
        $nombre = trim($nombre);

        $sql = 'INSERT INTO equipo(nombre, unidades) VALUES (?, ?)';
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute([$nombre, $unidades]);

    }

    public function actualizarUnidades(int $id, int $unidades): void
    {

        $sentencia = $this->pdo->prepare('UPDATE equipo SET unidades = ? WHERE id = ?');
        $sentencia->execute([$unidades, $id]);    }

    public function eliminar(int $id): void
    {
        $sentencia = $this->pdo->prepare('DELETE FROM equipo WHERE id = ?');
        $sentencia->execute([$id]);    }
}
