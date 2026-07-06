<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Código de Verificación</title>
</head>
<body style="margin:0; padding:0; background: #f4f4f4;">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background: #f4f4f4; min-height: 100vh;">
        <tr>
            <td align="center">
                <table cellpadding="0" cellspacing="0" width="420" style="background: #ffffff; border-radius: 14px; box-shadow: 0 2px 16px #00000012; margin: 32px 0;">
                    <tr>
                        <td style="padding: 32px 36px 24px 36px; text-align: center;">
                            <!-- Logo o nombre de la empresa -->
                            <div style="font-size: 26px; font-weight: bold; color: #08c18a; margin-bottom: 12px;">Sanchez Pharma</div>
                            <h2 style="color: #027d5b; margin: 0 0 18px 0; font-size: 20px;">Verificación de acceso de administrador</h2>
                            <p style="color: #333; font-size: 15px; margin-bottom: 18px;">
                                Hola,
                                <br>
                                Para completar tu inicio de sesión como <strong>administrador</strong>, por favor ingresa el siguiente código en la plataforma:
                            </p>
                            <div style="display: inline-block; background: #f4f4f4; color: #027d5b; border-radius: 8px; padding: 16px 36px; font-size: 30px; font-weight: bold; letter-spacing: 6px; margin: 16px 0 22px 0; border: 2px dashed #08c18a;">
                                {{ $verificationCode }}
                            </div>
                            <p style="color: #1f1f1f; font-size: 13px; margin-top: 18px;">
                                <strong>El código expirará en 15 minutos.</strong>
                            </p>
                            <p style="color: #888; font-size: 12px; margin-top: 14px;">
                                Si no solicitaste este código, puedes ignorar este mensaje.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background: #08c18a; color: #eaeaea; border-radius: 0 0 14px 14px; text-align: center; font-size: 12px; padding: 18px 0;">
                            &copy; {{ date('Y') }} Sanchez Pharma. Todos los derechos reservados.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
