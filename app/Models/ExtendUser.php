<?php
namespace App\Models;

use Tymon\JWTAuth\Contracts\JWTSubject;

class ExtendUser implements JWTSubject
{
    public $id;
    public $permiso;
    public $email;
    public $numeroCelular;

    public function __construct(array $data)
    {
        $this->id = (int) $data['id']; // asegurar tipo numérico
        $this->permiso =(int) $data['permiso'];
        $this->email = $data['email'];
        $this->numeroCelular =(int)$data['numeroCelular'];
    }

    public function getJWTIdentifier()
    {
        return $this->id;
    }

    public function getJWTCustomClaims()
    {
        return [
            "id" => $this->id,
            "permiso" => $this->permiso,
            "email" => $this->email,
            "numeroCelular" => $this->numeroCelular
        ];
    }
}
