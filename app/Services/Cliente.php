<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class Cliente implements InterfazIngreso
{
    private string $http1;
    private string $http2;

    private array $header1;
    private array $header2;

    public function __construct()
    {
        $this->http1 = config('services.users.url', 'http://127.0.0.1:8000/api/usuario');
        $this->header1 = [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . env('API_USUARIO_KEY')
        ];
        $this->http2 = config('services.users.url', 'http://127.0.0.1:8081/api/cliente');
        $this->header2 = [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . env('API_USUARIO_KEY')
        ];
    }

    public function registrarIngreso($nameUsuario, $Password){
        $cliente=$this->setClientes($nameUsuario);
        if(is_null($cliente)){
            return response()->json([
                "mensaje"=>"GEA no encontrado"
            ]);
        }
        
        try{
            
            $resp=Http::withHeaders($this->header1)->get($this->http1."/".$cliente[0]['Usuario_id']);
            $resp->throw();
            if(!Hash::check($Password,$resp['contacto']['password'])){
                return response()->json([
                    "mensaje"=>"contraseña incorrecta"
                ],400);
            }
            return [
                'id' => $resp['contacto']['Usuario_id'],
                'permiso' =>$resp['usuario']['permiso'] ,
                'email' => $resp['contacto']['email'],
                'numeroCelular' => $resp['contacto']['numeroCelular']
            ];
        }catch(RequestException $e){
            Log::error("Error al obtener cliente ".$e->getMessage());
        }catch(\Throwable $e){
            Log::error("Error inesperado al obtener usuario: ".$e->getMessage());
        }

    }

    public function setClientes($nameUsuario){
        try{
            $resp=Http::withHeaders($this->header2)->get($this->http2."/",$nameUsuario);
            $resp->throw();
            return $resp->json();
        }catch(RequestException $e){
            Log::error('Error al obtener cliente: ' . $e->getMessage());
            return null;
        }catch(\Throwable $e){
            Log::error('Error inesperado al obtener cliente: ' . $e->getMessage());
            return null;
        }
        
        
    }
}
    