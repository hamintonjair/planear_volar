<?php

namespace App\Libraries;

use App\Models\NotificacionConfigModel;
use Twilio\Rest\Client;

class NotificacionService
{
    protected NotificacionConfigModel $configModel;

    public function __construct()
    {
        $this->configModel = new NotificacionConfigModel();
    }

    /**
     * Envía un correo usando la cuenta configurada (Brevo API, Resend API o SMTP).
     */
    public function enviarCorreo(string $to, string $subject, string $bodyHtml, ?int $accountId = null, bool $wrapTemplate = true): array
    {
        $to = trim($to);
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Correo de destino inválido.'];
        }

        $cuenta = $accountId
            ? $this->configModel->obtenerCorreo($accountId)
            : $this->configModel->obtenerCorreoPredeterminado();

        if (!$cuenta) {
            return ['ok' => false, 'message' => 'No hay ninguna cuenta de correo configurada en Administración > Notificaciones.'];
        }

        $html = $wrapTemplate ? $this->renderPlantillaCorreo($subject, $bodyHtml) : $bodyHtml;
        $proveedor = strtolower(trim($cuenta['proveedor'] ?? 'brevo'));

        if ($proveedor === 'brevo') {
            return $this->enviarPorBrevo($cuenta, $to, $subject, $html);
        }

        if ($proveedor === 'resend') {
            return $this->enviarPorResend($cuenta, $to, $subject, $html);
        }

        return $this->enviarPorSmtp($cuenta, $to, $subject, $html);
    }

    private function enviarPorBrevo(array $cuenta, string $to, string $subject, string $html): array
    {
        $apiKey = trim((string) ($cuenta['api_key'] ?? ''));
        if ($apiKey === '') {
            return ['ok' => false, 'message' => 'Falta la API Key de Brevo.'];
        }

        $payload = [
            'sender' => [
                'name' => $cuenta['remitente_nombre'] ?: 'BRISA & DESTINO',
                'email' => $cuenta['remitente_correo'],
            ],
            'to' => [['email' => $to]],
            'subject' => $subject,
            'htmlContent' => $html,
        ];

        $ch = curl_init('https://api.brevo.com/v3/smtp/email');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => [
                'accept: application/json',
                'api-key: ' . $apiKey,
                'content-type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ]);
        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_message('error', 'Brevo cURL error: ' . $curlError);
            return ['ok' => false, 'message' => 'Error de conexión con Brevo: ' . $curlError];
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            return ['ok' => true, 'message' => 'Correo enviado correctamente vía Brevo.'];
        }

        $decoded = json_decode((string) $response, true);
        $detail = $decoded['message'] ?? $response;
        log_message('error', 'Brevo API error (' . $httpCode . '): ' . $detail);
        return ['ok' => false, 'message' => 'Brevo rechazó el envío (' . $httpCode . '): ' . $detail];
    }

    private function enviarPorResend(array $cuenta, string $to, string $subject, string $html): array
    {
        $apiKey = trim((string) ($cuenta['api_key'] ?? ''));
        if ($apiKey === '') {
            return ['ok' => false, 'message' => 'Falta la API Key de Resend.'];
        }

        $fromName = trim((string) ($cuenta['remitente_nombre'] ?: 'BRISA & DESTINO'));
        $fromEmail = trim((string) $cuenta['remitente_correo']);

        $payload = [
            'from' => $fromName . ' <' . $fromEmail . '>',
            'to' => [$to],
            'subject' => $subject,
            'html' => $html,
        ];

        $ch = curl_init('https://api.resend.com/emails');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ]);
        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_message('error', 'Resend cURL error: ' . $curlError);
            return ['ok' => false, 'message' => 'Error de conexión con Resend: ' . $curlError];
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            return ['ok' => true, 'message' => 'Correo enviado correctamente vía Resend.'];
        }

        $decoded = json_decode((string) $response, true);
        $detail = $decoded['message'] ?? $response;
        log_message('error', 'Resend API error (' . $httpCode . '): ' . $detail);
        return ['ok' => false, 'message' => 'Resend rechazó el envío (' . $httpCode . '): ' . $detail];
    }

    private function enviarPorSmtp(array $cuenta, string $to, string $subject, string $html): array
    {
        try {
            $email = \Config\Services::email();
            $email->initialize([
                'protocol' => 'smtp',
                'SMTPHost' => trim((string) ($cuenta['smtp_host'] ?? '')),
                'SMTPUser' => trim((string) ($cuenta['smtp_user'] ?? '')),
                'SMTPPass' => (string) ($cuenta['smtp_pass'] ?? ''),
                'SMTPPort' => (int) ($cuenta['smtp_port'] ?: 587),
                'SMTPCrypto' => trim((string) ($cuenta['smtp_crypto'] ?: 'tls')),
                'SMTPTimeout' => 12,
                'mailType' => 'html',
                'charset' => 'utf-8',
                'newline' => "\r\n",
                'CRLF' => "\r\n",
            ]);

            $email->setFrom($cuenta['remitente_correo'], $cuenta['remitente_nombre'] ?: 'BRISA & DESTINO');
            $email->setTo($to);
            $email->setSubject($subject);
            $email->setMessage($html);

            if ($email->send(false)) {
                return ['ok' => true, 'message' => 'Correo enviado correctamente vía SMTP.'];
            }

            $err = strip_tags($email->printDebugger(['headers']));
            log_message('error', 'SMTP error: ' . $err);
            return ['ok' => false, 'message' => 'Error SMTP: ' . mb_substr($err, 0, 220)];
        } catch (\Throwable $e) {
            log_message('error', 'SMTP exception: ' . $e->getMessage());
            return ['ok' => false, 'message' => 'Excepción SMTP: ' . $e->getMessage()];
        }
    }

    /**
     * Envía un SMS usando las credenciales de Twilio configuradas en base de datos.
     */
    public function enviarSms(string $to, string $messageBody, bool $forzarPrueba = false): array
    {
        $cfg = $this->configModel->obtenerSms();

        if (!$forzarPrueba && empty($cfg['activo'])) {
            return ['ok' => false, 'message' => 'El servicio de SMS (Twilio) está desactivado.'];
        }

        $sid = trim((string) ($cfg['account_sid'] ?? ''));
        $token = trim((string) ($cfg['auth_token'] ?? ''));
        $from = trim((string) ($cfg['from_number'] ?? ''));
        $prefijo = trim((string) ($cfg['codigo_pais_default'] ?: '+57'));

        if ($sid === '' || $token === '' || $from === '') {
            return ['ok' => false, 'message' => 'Faltan credenciales de Twilio (Account SID, Auth Token o Número remitente).'];
        }

        $destino = preg_replace('/\s+/', '', trim($to));
        if ($destino === '') {
            return ['ok' => false, 'message' => 'Número de teléfono destino vacío.'];
        }
        if (strpos($destino, '+') !== 0) {
            $destino = $prefijo . ltrim($destino, '0');
        }

        try {
            $twilio = new Client($sid, $token);
            $message = $twilio->messages->create($destino, [
                'from' => $from,
                'body' => $messageBody,
            ]);
            log_message('info', 'SMS Twilio enviado: ' . $message->sid . ' a ' . $destino);
            return ['ok' => true, 'message' => 'SMS enviado correctamente (SID: ' . $message->sid . ').'];
        } catch (\Throwable $e) {
            log_message('error', 'Error SMS Twilio: ' . $e->getMessage());
            return ['ok' => false, 'message' => 'Error Twilio: ' . $e->getMessage()];
        }
    }

    public function renderPlantillaCorreo(string $titulo, string $contenidoHtml): string
    {
        $anio = date('Y');
        return '<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Segoe UI,Arial,sans-serif;color:#0f172a;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:28px 12px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 8px 28px rgba(11,79,108,0.12);">
          <tr>
            <td style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);padding:26px 32px;text-align:center;">
              <h1 style="margin:0;color:#ffffff;font-size:22px;letter-spacing:0.5px;">&#9992; Brisa &amp; Destino</h1>
              <p style="margin:6px 0 0;color:#bae6fd;font-size:13px;">Agencia de Viajes y Turismo</p>
            </td>
          </tr>
          <tr>
            <td style="padding:28px 32px;">
              <h2 style="margin:0 0 14px;color:#0B4F6C;font-size:18px;">' . htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') . '</h2>
              <div style="font-size:14.5px;line-height:1.65;color:#334155;">' . $contenidoHtml . '</div>
            </td>
          </tr>
          <tr>
            <td style="background:#f8fafc;padding:18px 32px;text-align:center;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">
              &copy; ' . $anio . ' Brisa &amp; Destino &mdash; Todos los derechos reservados.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>';
    }
}
