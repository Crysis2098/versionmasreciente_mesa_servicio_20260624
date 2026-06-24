<?php
/*
    MESA DE SERVICIO
    Patrón basado en ACTIVACIONES_SL.

    En producción este archivo debe ser incluido/ejecutado desde el index global de TVTAS,
    donde ya existen variables como:
    $id_empleado, $callcenter, $id_perfil, etc.
*/

/* SOLO PRUEBAS LOCALES
   Comenta este bloque en producción si las variables ya vienen del index global.
*/
// $id_empleado = 5274;
// $callcenter = 1;
// $id_perfil = 15;

ini_set('display_errors', 1);
error_reporting(E_ALL);

/*
    Conexión global TVTAS.
    Se usa __DIR__ para evitar errores por rutas relativas.
*/
require_once __DIR__ . '/../CONEXION_CON_UTF8.PHP';

/*
    Includes del módulo.
*/
if (file_exists(__DIR__ . '/detectar_plantilla.php')) {
    include __DIR__ . '/detectar_plantilla.php';
}

include __DIR__ . '/FUNCIONES/usuarios.php';
include __DIR__ . '/FUNCIONES/roles.php';
include __DIR__ . '/MODELS/mesa_trabajo_model.php';

/*
    Validación mínima de variables heredadas.
*/
if (!isset($id_empleado)) {
    $id_empleado = 0;
}

if (!isset($callcenter)) {
    $callcenter = 0;
}

if (!isset($id_perfil)) {
    $id_perfil = 0;
}

$id_empleado = (int)$id_empleado;
$callcenter = (int)$callcenter;
$id_perfil = (int)$id_perfil;

/*
    Sesión para endpoints AJAX.
    Esto permite que los AJAX no dependan de POST para identificar al usuario.
*/
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$_SESSION['id_empleado'] = $id_empleado;
$_SESSION['callcenter'] = $callcenter;
$_SESSION['id_perfil'] = $id_perfil;

/*
    Arrays de permisos desde BD.
    Estilo ACTIVACIONES_SL: usuarios.php obtiene listas de ids.
*/
$usuarios_mesa = obtener_usuarios_mesa_servicio($conn);
$administradores_mesa = obtener_administradores_mesa_servicio($conn);
$desarrolladores_mesa = obtener_desarrolladores_mesa_servicio_bd($conn);
$supervisores_mesa = obtener_supervisores_mesa_servicio($conn);
$ejecutivos_mesa = obtener_ejecutivos_mesa_servicio($conn);
$administrativos_mesa = obtener_administrativos_mesa_servicio($conn);

/*
    Tipo de usuario dentro del módulo.
*/
$tipo_usuario = obtener_tipo_usuario_mesa_servicio(
    $id_empleado,
    $administradores_mesa,
    $desarrolladores_mesa,
    $supervisores_mesa,
    $ejecutivos_mesa,
    $administrativos_mesa,
    $usuarios_mesa
);

/*
    Vista actual.
*/
$vista = isset($_GET['vista']) ? trim($_GET['vista']) : '';

if ($vista === '') {
    $vista = obtener_vista_inicial_mesa_servicio($tipo_usuario);
}

/*
    Menú y permisos de vistas.
*/
$menu_botones = obtener_menu_por_tipo_mesa_servicio($tipo_usuario);

$vistas_permitidas = obtener_vistas_permitidas_mesa_servicio($tipo_usuario);

$vista_permitida = in_array($vista, $vistas_permitidas, true);

/*
    Datos comunes del usuario.
*/
$empleado_actual = null;

if ($id_empleado > 0) {
    $empleado_actual = obtener_empleado_mesa($conn, $id_empleado);
}

$puede_desarrollo = puede_entrar_desarrollo_mesa($tipo_usuario);
$es_supervisor = ($tipo_usuario === 'supervisor' || $tipo_usuario === 'administrador_mesa');
$es_desarrollador = ($tipo_usuario === 'desarrollador' || $tipo_usuario === 'administrador_mesa');

/*
    Supervisores y administradores ven general.
    Desarrolladores ven principalmente sus propias incidencias.
*/
$solo_propias = true;

if ($tipo_usuario === 'supervisor' || $tipo_usuario === 'administrador_mesa') {
    $solo_propias = false;
}

/*
    Header.
*/
include __DIR__ . '/VIEWS/LAYOUTS/header.php';

/*
    Seguridad real de vistas.
    Aunque alguien manipule la URL, si no tiene permiso no entra.
*/
if ($tipo_usuario === 'sin_acceso' || $vista === 'sin_acceso' || !$vista_permitida) {
    include __DIR__ . '/VIEWS/LAYOUTS/acceso_denegado.php';
    echo '</body></html>';
    sqlsrv_close($conn);
    exit;
}

/*
    Menú principal.
*/
include __DIR__ . '/VIEWS/LAYOUTS/menu_principal.php';

echo '<br><br>';

/*
    Routing simple del módulo.
*/
switch ($vista) {

    case 'reportar_ticket':
        $nombre_reporta = isset($empleado_actual['nombre'])
            ? $empleado_actual['nombre']
            : 'Usuario no detectado';

        include __DIR__ . '/VIEWS/TICKETS/reportar.php';
        break;

    case 'bitacora':
    case 'bitacora_desarrollo':
        if (!$puede_desarrollo) {
            include __DIR__ . '/VIEWS/LAYOUTS/acceso_denegado.php';
            break;
        }

        $jerarquia = obtener_jerarquia_mesa($conn, $id_empleado);

        $nombre_captura = isset($empleado_actual['nombre'])
            ? $empleado_actual['nombre']
            : 'Usuario no detectado';

        $fecha_captura = date('Y-m-d H:i:s');

        $stmt_incidencias = listar_incidencias_mesa(
            $conn,
            $id_empleado,
            $solo_propias
        );

        include __DIR__ . '/VIEWS/BITACORA/index.php';
        break;

    case 'registro_semanal':
        if (!$puede_desarrollo) {
            include __DIR__ . '/VIEWS/LAYOUTS/acceso_denegado.php';
            break;
        }

        $anio_actual = (int)date('Y');
        $mes_actual = (int)date('n');

        $year = isset($_GET['year']) ? (int)$_GET['year'] : $anio_actual;
        $month = isset($_GET['month']) ? (int)$_GET['month'] : $mes_actual;

        if ($year < 2000 || $year > 2100) {
            $year = $anio_actual;
        }

        if ($month < 1 || $month > 12) {
            $month = $mes_actual;
        }

        $resultado_semanal = listar_registro_semanal_mesa(
            $conn,
            $id_empleado,
            $solo_propias,
            $year,
            $month
        );

        $stmt_incidencias = $resultado_semanal['stmt'];
        $tiempos_por_semana = $resultado_semanal['tiempos'];

        include __DIR__ . '/VIEWS/BITACORA/registro_semanal.php';
        break;

    case 'asignaciones':
        if (!$puede_desarrollo) {
            include __DIR__ . '/VIEWS/LAYOUTS/acceso_denegado.php';
            break;
        }

        $stmt_asignaciones = listar_tickets_asignados_mesa(
            $conn,
            $id_empleado,
            $es_supervisor
        );

        include __DIR__ . '/VIEWS/TICKETS/asignaciones.php';
        break;

    case 'asignar':
        if (!$puede_desarrollo) {
            include __DIR__ . '/VIEWS/LAYOUTS/acceso_denegado.php';
            break;
        }

        $desarrolladores_mesa_lista = listar_desarrolladores_mesa_servicio($conn);
        $stmt_tickets = listar_tickets_para_asignar_mesa($conn);

        include __DIR__ . '/VIEWS/TICKETS/asignar.php';
        break;

    default:
        echo '<div id="cam_titulo"><span>Vista no encontrada</span></div>';
        echo '<div id="contenido_formulario">';
        echo '<section class="form-card">';
        echo '<div class="form-card-header">';
        echo '<h2>La vista solicitada no existe</h2>';
        echo '<p>Regresa al menú principal.</p>';
        echo '</div>';
        echo '</section>';
        echo '</div>';
        break;
}

echo '</body></html>';

// sqlsrv_close($conn);
?>