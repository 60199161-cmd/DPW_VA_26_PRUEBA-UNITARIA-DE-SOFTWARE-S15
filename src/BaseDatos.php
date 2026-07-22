<?php

class BaseDatos
{
    private array $usuarios = [];

    public function insertarUsuario(string $nombre, string $email): bool
    {
        if (empty($email)) {
            return false;
        }

        $this->usuarios[] = [
            'nombre' => $nombre,
            'email' => $email
        ];

        return true;
    }

    public function contarUsuarios(): int
    {
        return count($this->usuarios);
    }
}