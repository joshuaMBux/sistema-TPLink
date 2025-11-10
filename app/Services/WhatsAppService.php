<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Notificacion;

class WhatsAppService
{
    private $instanceId;
    private $token;
    private $baseUrl;

    public function __construct()
    {
        $this->instanceId = config('whatsapp.ultramsg.instance_id');
        $this->token = config('whatsapp.ultramsg.token');
        $this->baseUrl = "https://api.ultramsg.com/{$this->instanceId}";
    }

    /**
     * Enviar mensaje de texto
     */
    public function enviarTexto($numero, $mensaje)
    {
        try {
            $response = Http::post("{$this->baseUrl}/messages/chat", [
                'token' => $this->token,
                'to' => $this->formatearNumero($numero),
                'body' => $mensaje
            ]);

            $data = $response->json();
            
            if ($response->successful() && isset($data['sent']) && $data['sent'] === true) {
                Log::info('WhatsApp mensaje enviado exitosamente', [
                    'numero' => $numero,
                    'mensaje_id' => $data['id'] ?? null
                ]);
                return [
                    'success' => true,
                    'message_id' => $data['id'] ?? null,
                    'data' => $data
                ];
            }

            Log::error('Error enviando mensaje WhatsApp', [
                'numero' => $numero,
                'response' => $data
            ]);

            return [
                'success' => false,
                'error' => $data['error'] ?? 'Error desconocido'
            ];

        } catch (Exception $e) {
            Log::error('Excepción enviando WhatsApp', [
                'numero' => $numero,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Enviar mensaje con imagen
     */
    public function enviarImagen($numero, $mensaje, $imagenUrl)
    {
        try {
            $response = Http::post("{$this->baseUrl}/messages/image", [
                'token' => $this->token,
                'to' => $this->formatearNumero($numero),
                'image' => $imagenUrl,
                'caption' => $mensaje
            ]);

            $data = $response->json();
            
            if ($response->successful() && isset($data['sent']) && $data['sent'] === true) {
                return [
                    'success' => true,
                    'message_id' => $data['id'] ?? null,
                    'data' => $data
                ];
            }

            return [
                'success' => false,
                'error' => $data['error'] ?? 'Error desconocido'
            ];

        } catch (Exception $e) {
            Log::error('Excepción enviando imagen WhatsApp', [
                'numero' => $numero,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Enviar mensaje con documento
     */
    public function enviarDocumento($numero, $mensaje, $documentoUrl, $nombre = null)
    {
        try {
            $response = Http::post("{$this->baseUrl}/messages/document", [
                'token' => $this->token,
                'to' => $this->formatearNumero($numero),
                'document' => $documentoUrl,
                'caption' => $mensaje,
                'filename' => $nombre ?? 'documento.pdf'
            ]);

            $data = $response->json();
            
            if ($response->successful() && isset($data['sent']) && $data['sent'] === true) {
                return [
                    'success' => true,
                    'message_id' => $data['id'] ?? null,
                    'data' => $data
                ];
            }

            return [
                'success' => false,
                'error' => $data['error'] ?? 'Error desconocido'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Obtener estado de la instancia
     */
    public function obtenerEstado()
    {
        try {
            $response = Http::get("{$this->baseUrl}/instance/status", [
                'token' => $this->token
            ]);

            return $response->json();
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Formatear número de teléfono
     */
    private function formatearNumero($numero)
    {
        // Eliminar espacios y caracteres especiales
        $numero = preg_replace('/[^0-9]/', '', $numero);
        
        // Si no empieza con código de país, agregar Bolivia (+591)
        if (!str_starts_with($numero, '591')) {
            $numero = '591' . $numero;
        }
        
        // Agregar @ para WhatsApp
        return $numero . '@c.us';
    }

    /**
     * Obtener información de contacto
     */
    public function obtenerContacto($numero)
    {
        try {
            $response = Http::get("{$this->baseUrl}/contacts/check", [
                'token' => $this->token,
                'chatId' => $this->formatearNumero($numero)
            ]);

            return $response->json();
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}
