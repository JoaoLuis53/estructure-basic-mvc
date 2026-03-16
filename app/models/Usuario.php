<?php

namespace App\Models;

class Usuario
{
    public function getUserData()
    {
        return [
            'nome' => 'Alessandro Kobs',
            'idade' => 34,
            'email' => 'alessandro@kobs.com.br'
        ];
    }
}