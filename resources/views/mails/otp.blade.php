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
            color: #ffffff;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
            margin: 0;
        }

        .content {
            padding: 40px 30px;
        }

        .greeting {
            font-size: 16px;
            color: #333333;
            margin-bottom: 15px;
        }

        .greeting strong {
            font-weight: 600;
        }

        .message {
            font-size: 16px;
            color: #555555;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        .otp-box {
            background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
            border: 2px dashed #f97316;
            border-radius: 12px;
            padding: 30px 20px;
            text-align: center;
            margin: 30px 0;
        }

        .otp-code {
            font-size: 48px;
            font-weight: bold;
            letter-spacing: 12px;
            color: #f97316;
            font-family: 'Courier New', 'Courier', monospace;
            margin: 0;
        }

        .expires {
            font-size: 14px;
            color: #c2410c;
            font-weight: 600;
            margin-top: 15px;
        }

        .warning-box {
            background: #fff7ed;
            border-left: 4px solid #f97316;
            padding: 15px;
            margin: 25px 0;
            border-radius: 4px;
        }

        .warning-title {
            font-weight: 600;
            color: #c2410c;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .warning-text {
            color: #c2410c;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        .warning-text li {
            margin-bottom: 8px;
        }

        .divider {
            border: none;
            border-top: 1px solid #e0e0e0;
            margin: 25px 0;
        }

        .footer-text {
            font-size: 14px;
            color: #666666;
            margin-bottom: 15px;
            line-height: 1.8;
        }

        .footer-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .footer-link:hover {
            text-decoration: underline;
        }

        .footer {
            background: #f9f9f9;
            border-top: 1px solid #e0e0e0;
            padding: 25px 30px;
            text-align: center;
        }

        .footer-small {
            font-size: 12px;
            color: #999999;
            margin: 5px 0;
        }

        @media (max-width: 600px) {
            .content {
                padding: 25px 20px;
            }

            .otp-code {
                font-size: 36px;
                letter-spacing: 8px;
            }

            .header {
                padding: 30px 20px;
            }

            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🔐 Código de Seguridad</h1>
            <p>Verificación de Identidad</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Hola <strong>Usuario</strong>,
            </div>

            <div class="message">
                Tu código OTP (One-Time Password) para verificar tu identidad es el siguiente. Cópialo y pégalo en la aplicación.
            </div>

            <!-- OTP Code -->
            <div class="otp-box">
                <div class="otp-code">{{ $code }}</div>
                <div class="expires">⏱️ Expira en {{ $expires }} minutos</div>
            </div>

            <!-- Divider -->
            <hr class="divider">

            <!-- Warning -->
            <div class="warning-box">
                <div class="warning-title">⚠️ Importante - Por tu seguridad</div>
                <div class="warning-text">
                    <ul style="list-style: none; padding: 0;">
                        <li>✓ No compartas este código con nadie</li>
                        <li>✓ Nunca te pediremos este código por teléfono o redes sociales</li>
                        <li>✓ Si no solicitaste este código, ignora este mensaje</li>
                        <li>✓ Borra este correo después de usar el código</li>
                    </ul>
                </div>
            </div>

            <!-- Support -->
            <div class="footer-text">
                Si tienes preguntas o problemas, contáctanos a <a href="mailto:soporte@example.com" class="footer-link">soporte@example.com</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-small">
                © 2024 autoservicios Delivery - Todos los derechos reservados
            </div>
            <div class="footer-small">
                Este es un mensaje automático, por favor no respondas a este correo
            </div>
        </div>
    </div>
</body>
</html>
