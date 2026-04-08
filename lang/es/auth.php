<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Líneas de lenguaje de autenticación
    |--------------------------------------------------------------------------
    |
    | Las siguientes líneas de lenguaje se utilizan durante la autenticación para varios
    | mensajes que necesitamos mostrar al usuario. Eres libre de modificar
    | estas líneas de lenguaje según los requisitos de tu aplicación.
    |
    */

    'failed'   => 'Estas credenciales no coinciden con nuestros registros.',
    'throttle' => 'Demasiados intentos de inicio de sesión. Por favor, inténtelo de nuevo en :seconds segundos.',

    'full_name'        => 'Nombre Completo',
    'email'            => 'Correo Electrónico',
    'password'         => 'Contraseña',
    'confirm_password' => 'Confirmar Contraseña',
    'remember_me'      => 'Recuérdame',
    'sign_in'          => 'Iniciar Sesión',
    'sign_out'         => 'Cerrar Sesión',
    'register'         => 'Registrarse',

    'login' => [
        'title'               => 'Inicia sesión para comenzar tu sesión',
        'forgot_password'     => 'Olvidé mi contraseña',
    ],

    'registration' => [
        'title'           => 'Registrar una nueva membresía',
        'i_agree'         => 'Estoy de acuerdo con',
        'terms'           => 'los términos',
        'have_membership' => 'Ya tengo una membresía',
    ],

    'forgot_password' => [
        'title'          => '¿Olvidaste tu contraseña? Aquí puedes recuperar fácilmente una nueva contraseña.',
        'send_pwd_reset' => 'Enviar enlace de restablecimiento de contraseña',
    ],

    'reset_password' => [
        'title'         => 'Estás a solo un paso de tu nueva contraseña, recupera tu contraseña ahora.',
        'reset_pwd_btn' => 'Restablecer Contraseña',
    ],

    'confirm_passwords' => [
        'title'                => 'Por favor confirma tu contraseña antes de continuar.',
        'forgot_your_password' => '¿Olvidaste tu contraseña?',
    ],

    'verify_email' => [
        'title'       => 'Verifica tu dirección de correo electrónico',
        'success'     => 'Un nuevo enlace de verificación ha sido enviado a tu dirección de correo electrónico',
        'notice'      => 'Antes de continuar, por favor revisa tu correo electrónico para un enlace de verificación. Si no recibiste el correo electrónico,',
        'another_req' => 'haz clic aquí para solicitar otro',
    ],

    'emails' => [
        'password' => [
            'reset_link' => 'Haz clic aquí para restablecer tu contraseña',
        ],
    ],
];
