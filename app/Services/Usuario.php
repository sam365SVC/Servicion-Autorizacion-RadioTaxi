<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class Usuario implements InterfazIngreso
{
    private string $http;
    private array $headers;

    public function __construct()
    {
        $this->http = config('services.users.url', 'http://localhost:8000/api/usuario');
        $this->headers = [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . env('API_USUARIO_KEY')
        ];
    }

    public function registrarIngreso($nameUsuario, $Password)
    {
        $usuario = $this->getData($nameUsuario);

        Log::info('Usuario obtenido: ' . json_encode($usuario));

        if (is_null($usuario)) {
            return response()->json(['mensaje' => 'no se pudo obtener el usuario'], 500);
        }

        // Validar que el email coincida
        if ($usuario['email'] !== $nameUsuario) {
            return response()->json(['mensaje' => 'no se encontró al usuario'], 400);
        }

        // Validar contraseña
        if (!Hash::check($Password, $usuario['password'])) {
            return response()->json(['mensaje' => 'contraseña incorrecta'], 400);
        }
        $permiso=$this->getPermiso($usuario['Usuario_id']);
        return [
            'id' => $usuario['Usuario_id'],
            'permiso' => $permiso,
            'email' => $usuario['email'],
            'numeroCelular' => $usuario['numeroCelular']
        ];

    }

    public function getData($nameUsuario)
    {
        try {
            $resp = Http::withHeaders($this->headers)->get($this->http . "/gmail/" . $nameUsuario);
            $resp->throw();

            Log::info('Respuesta cruda del servicio usuarios: ' . json_encode($resp->json()));

            return $resp->json(); // devuelve directamente el usuario
        } catch (RequestException $e) {
            Log::error('Error al obtener usuario: ' . $e->getMessage());
            return null;
        } catch (\Throwable $e) {
            Log::error('Error inesperado al obtener usuario: ' . $e->getMessage());
            return null;
        }
    }
    public function getPermiso($id){
        try{
            $resp=Http::withHeaders($this->headers)->get($this->http."/".$id);
            $resp->throw();
            
            $data=$resp->json();
            Log::info("El permiso es: ".$data['usuario']['permiso']);

            return $data['usuario']['permiso'] ?? null;
        }catch (\Throwable $e) {
            Log::error('Error inesperado al obtener usuario: ' . $e->getMessage());
            return null;
        }   
    }
}
