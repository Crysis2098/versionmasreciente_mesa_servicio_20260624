<?php

/*
    FUNCIONES/roles.php
    Mesa de Servicio

    Basado en ACTIVACIONES_SL:
    usuarios.php obtiene usuarios desde BD.
    roles.php interpreta esos arreglos y arma permisos/menú.
*/

function obtener_tipo_usuario_mesa_servicio(
    $id_empleado,
    $administradores_mesa,
    $desarrolladores_mesa,
    $supervisores_mesa,
    $ejecutivos_mesa,
    $administrativos_mesa,
    $usuarios_mesa = []
) {
    $id_empleado = (int)$id_empleado;

    if (!empty($usuarios_mesa) && !in_array($id_empleado, $usuarios_mesa, true)) {
        return 'sin_acceso';
    }

    /*
        Orden de prioridad:
        1. Administrador del módulo
        2. Supervisor
        3. Desarrollador
        4. Ejecutivo
        5. Administrativo
        6. Usuario genérico
    */
    if (in_array($id_empleado, $administradores_mesa, true)) {
        return 'administrador_mesa';
    }

    if (in_array($id_empleado, $supervisores_mesa, true)) {
        return 'supervisor';
    }

    if (in_array($id_empleado, $desarrolladores_mesa, true)) {
        return 'desarrollador';
    }

    if (in_array($id_empleado, $ejecutivos_mesa, true)) {
        return 'ejecutivo';
    }

    if (in_array($id_empleado, $administrativos_mesa, true)) {
        return 'administrativo';
    }

    if (in_array($id_empleado, $usuarios_mesa, true)) {
        return 'usuario';
    }

    return 'sin_acceso';
}

function puede_entrar_desarrollo_mesa($tipo_usuario)
{
    return in_array(
        $tipo_usuario,
        ['administrador_mesa', 'supervisor', 'desarrollador'],
        true
    );
}

function obtener_menu_por_tipo_mesa_servicio($tipo_usuario)
{
    /*
        Check del módulo Mesa de Servicio.
        Igual que ACTIVACIONES_SL, el módulo debe navegar dentro del index global.
    */
    $base = '?check=6641311250';

    switch ($tipo_usuario) {

        case 'administrador_mesa':
            return [
                [
                    'label' => 'Reportar Incidencia',
                    'url'   => $base . '&vista=reportar_ticket',
                    'icono' => '📝'
                ],
                [
                    'label' => 'Bitácora - Desarrollo',
                    'url'   => $base . '&vista=bitacora_desarrollo',
                    'icono' => '▦'
                ],
                [
                    'label' => 'Registro Semanal',
                    'url'   => $base . '&vista=registro_semanal',
                    'icono' => '▤'
                ],
                [
                    'label' => 'Asignaciones',
                    'url'   => $base . '&vista=asignaciones',
                    'icono' => '☑'
                ],
                [
                    'label' => 'Asignar',
                    'url'   => $base . '&vista=asignar',
                    'icono' => '✎'
                ],
            ];

        case 'supervisor':
            return [
                [
                    'label' => 'Reportar Ticket',
                    'url'   => $base . '&vista=reportar_ticket',
                    'icono' => '📝'
                ],
                [
                    'label' => 'Asignaciones',
                    'url'   => $base . '&vista=asignaciones',
                    'icono' => '☑'
                ],
                [
                    'label' => 'Asignar',
                    'url'   => $base . '&vista=asignar',
                    'icono' => '✎'
                ],
            ];

        case 'desarrollador':
            return [
                [
                    'label' => 'Reportar Incidencia',
                    'url'   => $base . '&vista=reportar_ticket',
                    'icono' => '📝'
                ],
                [
                    'label' => 'Bitácora - Desarrollo',
                    'url'   => $base . '&vista=bitacora_desarrollo',
                    'icono' => '▦'
                ],
                [
                    'label' => 'Registro Semanal',
                    'url'   => $base . '&vista=registro_semanal',
                    'icono' => '▤'
                ],
                [
                    'label' => 'Asignaciones',
                    'url'   => $base . '&vista=asignaciones',
                    'icono' => '☑'
                ],
                [
                    'label' => 'Asignar',
                    'url'   => $base . '&vista=asignar',
                    'icono' => '✎'
                ],
            ];

        case 'ejecutivo':
        case 'administrativo':
        case 'usuario':
            return [
                [
                    'label' => 'Reportar Ticket',
                    'url'   => $base . '&vista=reportar_ticket',
                    'icono' => '📝'
                ],
            ];

        default:
            return [];
    }
}

function obtener_vistas_permitidas_mesa_servicio($tipo_usuario)
{
    switch ($tipo_usuario) {

        case 'administrador_mesa':
            return [
                'reportar_ticket',
                'bitacora',
                'bitacora_desarrollo',
                'registro_semanal',
                'asignaciones',
                'asignar'
            ];

        case 'desarrollador':
            return [
                'reportar_ticket',
                'bitacora',
                'bitacora_desarrollo',
                'registro_semanal',
                'asignaciones',
                'asignar'
            ];

        case 'supervisor':
            return [
                'reportar_ticket',
                'asignaciones',
                'asignar'
            ];

        case 'ejecutivo':
        case 'administrativo':
        case 'usuario':
            return [
                'reportar_ticket'
            ];

        default:
            return [];
    }
}

function obtener_vista_inicial_mesa_servicio($tipo_usuario)
{
    switch ($tipo_usuario) {

        case 'administrador_mesa':
        case 'desarrollador':
            return 'asignaciones';

        case 'supervisor':
            return 'asignar';

        case 'ejecutivo':
        case 'administrativo':
        case 'usuario':
            return 'reportar_ticket';

        default:
            return 'sin_acceso';
    }
}

/*
    Compatibilidad con nombres usados en versiones anteriores.
    Esto evita errores si algún AJAX o script viejo todavía llama estas funciones.
*/


function obtener_menu_mesa_trabajo($tipo_usuario, $id_empleado = 0)
{
    return obtener_menu_por_tipo_mesa_servicio($tipo_usuario);
}

?>