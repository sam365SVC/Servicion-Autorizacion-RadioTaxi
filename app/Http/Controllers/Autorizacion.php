<?php

namespace App\Http\Controllers;

use App\Models\ExtendUser;
use App\Services\Cliente;
use App\Services\Usuario;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class Autorizacion
{
    public function Autorizacion(Request $request)
    {
        $validation=Validator::make($request->all(),[
            'nombre'=>'required|string',
            'password'=>'required|string'
        ]);

        if($validation->fails())
        {
            return response()->json(['error'=>$validation->errors()],400);
        }
        if(filter_var($request->nombre, FILTER_VALIDATE_EMAIL))
        {
            $usuario = new Usuario();
            $datos = $usuario->registrarIngreso($request->nombre, $request->password);
            if(!$datos){
                return response()->json(["mensaje"=>"usuarioa no encontrado"],404);
            }
            $datosJWT = [
                "id" => $datos['id'],
                "permiso" => $datos['permiso'],
                "email" => $datos['email'],
                "numeroCelular" => $datos['numeroCelular']
            ];
            $user=new ExtendUser($datosJWT);
            $token = JWTAuth::fromUser($user);

            return response()->json(['token' => $token]);
        }
        if(strlen($request->nombre)<7)
        {
            $cliente=new Cliente();
            $datos = $cliente->registrarIngreso($request->nombre, $request->password);
            if(!$datos){
                return response()->json(["mensaje"=>"usuario no encontrado"],404);
            }
            $datosJWT = [
                "id" => $datos['id'],
                "permiso" => $datos['permiso'],
                "email" => $datos['email'],
                "numeroCelular" => $datos['numeroCelular']
            ];
            $user=new ExtendUser($datosJWT);
            $token = JWTAuth::fromUser($user);

            return response()->json(['token' => $token]);
        }
        else
        {
            return response()->json(['message'=>'datos Incorrectos'],400);
        }
    }   
}
