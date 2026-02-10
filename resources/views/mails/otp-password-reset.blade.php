<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .header {
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
            padding: 40px 20px;
            text-align: center;
            color: white;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .content {
            padding: 40px 30px;
            text-align: center;
        }

        .message {
            font-size: 16px;
            color: #333;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        .otp-box {
            background: #f9f9f9;
            border-left: 4px solid #f97316;
            padding: 20px;
            margin: 30px 0;
            border-radius: 8px;
        }

        .otp-code {
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 8px;
            color: #f97316;
            font-family: 'Courier New', monospace;
            margin: 15px 0;
        }

        .otp-expires {
            font-size: 12px;
            color: #999;
            margin-top: 10px;
        }

        .warning {
            background: #fff7ed;
            border: 1px solid #f97316;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 13px;
            color: #c2410c;
        }

        .footer {
            background: #f9f9f9;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
            border-top: 1px solid #e0e0e0;
        }

        .footer p {
            margin: 5px 0;
        }

        .highlight {
            color: #f97316;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔑 Restablecer Contraseña</h1>
            <p>Código de verificación</p>
        </div>

        <div class="content">
            <div class="message">
                <p>Hemos recibido una solicitud para restablecer tu contraseña.</p>
                <p style="margin-top: 15px;">Usa el siguiente código para verificar tu identidad:</p>
            </div>

            <div class="otp-box">
                <p style="color: #666; margin-bottom: 10px;">Tu código de verificación:</p>
                <div class="otp-code">{{ $code }}</div>
                <p class="otp-expires">Este código expira en <strong>{{ $expires }} minutos</strong></p>
            </div>

            <div class="warning">
                <strong>ℹ️ Información importante:</strong><br>
                • Usa este código para restablecer tu contraseña<br>
                • Nunca compartas este código con nadie<br>
                • Si no solicitaste cambiar tu contraseña, ignora este mensaje
            </div>

            <p style="color: #666; font-size: 14px; margin-top: 25px;">
                Por razones de seguridad, si no reconoces esta actividad, por favor <span class="highlight">contacta con nuestro equipo de soporte</span> inmediatamente.
            </p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} autoservicios. Todos los derechos reservados.</p>
            <p>Este es un email automático, por favor no respondas.</p>
            <p><a href="#" style="color: #999; text-decoration: none;">Política de privacidad</a> | <a href="#" style="color: #999; text-decoration: none;">Términos de servicio</a></p>
        </div>
    </div>
</body>
</html>
