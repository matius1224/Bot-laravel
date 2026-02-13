<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;

class BotAgendarCita extends Command
{
    protected $signature = 'bot:agendar-cita';
    protected $description = 'Ejecuta el bot que verifica y agenda citas automáticamente';

    public function handle()
    {
        $this->info('Ejecutando bot de citas...');

        // Ejecutamos el script Node.js
        $resultado = shell_exec('node bot/agendar-cita.js 2>&1');
        $this->info($resultado);
        Log::info($resultado);

        // Si el script retorna 0 → citas disponibles
        if (str_contains($resultado, '✅ Citas disponibles')) {
            $this->enviarNotificacionWhatsApp();
            $this->emitirSonido();
        } else {
            $this->info('No hay disponibilidad aún.');
        }
    }

    private function enviarNotificacionWhatsApp()
    {
        $this->info('Enviando mensaje de WhatsApp...');

        try {
            $sid = env('TWILIO_SID');
            $token = env('TWILIO_TOKEN');
            $from = env('TWILIO_WHATSAPP_FROM');
            $to = env('TWILIO_WHATSAPP_TO');

            $client = new Client($sid, $token);
            $client->messages->create($to, [
                'from' => $from,
                'body' => '✅ ¡Cita disponible! Ingresa ahora para agendarla: https://passports.appoloatiende.com/home/agendar'
            ]);

            $this->info('¡WhatsApp enviado correctamente!');
            Log::info('WhatsApp enviado correctamente');
        } catch (\Exception $e) {
            $this->info('Error enviando WhatsApp: ' . $e->getMessage());
            Log::error('Error enviando WhatsApp: ' . $e->getMessage());
        }
    }

    private function emitirSonido()
    {
        $this->info('🔔 Reproduciendo sonido...');
        echo "\007"; // beep en terminal
    }
}
