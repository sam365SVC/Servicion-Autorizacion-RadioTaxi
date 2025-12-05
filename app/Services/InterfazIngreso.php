<?php
namespace App\Services;

use DatosCookie;

Interface InterfazIngreso
{
    public function registrarIngreso($nameUsuario, $Password);
}