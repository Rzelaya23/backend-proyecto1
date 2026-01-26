<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmation; // El Mailable que crearás
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailPreviewController extends Controller
{
    // Este método es para el endpoint /v1/email/send
    public function send(Request $request)
    {
        try {
            // 1. Recibimos el email del destinatario desde el JSON
            $recipientEmail = $request->input('recipient_email');

            // 2. Obtenemos el resto de la información de la compra
            $orderData = $request->all();

            // 3. Enviamos el correo usando el Mailable
            // Esto usa la configuración que pusiste en el .env de Mailtrap
            Mail::to($recipientEmail)->send(new OrderConfirmation($orderData));

            return response()->json([
                'status' => 'success',
                'message' => '¡Correo enviado con éxito a Mailtrap!',
                'data_sent' => $orderData
            ], 200);

        } catch (\Exception $e) {
            // Si algo falla (como las credenciales), lo veremos aquí
            return response()->json([
                'status' => 'error',
                'message' => 'Hubo un problema al enviar el correo: ' . $e->getMessage()
            ], 500);
        }
    }
}
