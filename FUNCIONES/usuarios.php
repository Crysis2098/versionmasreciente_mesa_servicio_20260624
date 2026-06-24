<?php

/*
    FUNCIONES/usuarios.php
    Mesa de Servicio

    Basado en el patrón de ACTIVACIONES_SL.
    Aquí solo se obtienen arreglos de id_empleado desde BD.
*/

function obtener_ids_desde_consulta($conn, $sql, $params = [])
{
    $ids = [];

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        return $ids;
    }

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        if (isset($row['id_empleado'])) {
            $ids[] = (int)$row['id_empleado'];
        }
    }

    return $ids;
}

/*
    Todos los usuarios existentes.
    No usamos columna estatus porque en producción no existe.
*/
function obtener_usuarios_mesa_servicio($conn)
{
    $sql = "SELECT id_empleado
            FROM tbl_empleados";

    return obtener_ids_desde_consulta($conn, $sql);
}

/*
    Administradores especiales de Mesa de Servicio.
    Puedes ajustar esta lista conforme autorices usuarios.
*/
function obtener_administradores_mesa_servicio($conn)
{
    $sql = "SELECT id_empleado
            FROM tbl_empleados
            WHERE id_empleado IN (546, 8804, 6046, 1602, 5274, 1971)";

    return obtener_ids_desde_consulta($conn, $sql);
}

/*
    Desarrolladores.
    Por lo que venimos manejando, id_perfil = 15 representa desarrollo.
*/
function obtener_desarrolladores_mesa_servicio_bd($conn)
{
    $sql = "SELECT id_empleado
            FROM tbl_empleados
            WHERE id_perfil = 15";

    return obtener_ids_desde_consulta($conn, $sql);
}

/*
    Supervisores.
    Se obtienen desde tbl_empleados_super.
    Se usa alias id_empleado para reutilizar obtener_ids_desde_consulta().
*/
function obtener_supervisores_mesa_servicio($conn)
{
    $sql = "SELECT DISTINCT id_super AS id_empleado
            FROM tbl_empleados_super";

    return obtener_ids_desde_consulta($conn, $sql);
}

/*
    Ejecutivos.
    Igual que en ACTIVACIONES_SL: id_perfil = 1.
*/
function obtener_ejecutivos_mesa_servicio($conn)
{
    $sql = "SELECT id_empleado
            FROM tbl_empleados
            WHERE id_perfil = 1";

    return obtener_ids_desde_consulta($conn, $sql);
}

/*
    Administrativos / validación / otros usuarios internos.
    Si después tienes perfiles específicos, aquí se ajusta.
    Por ahora se toma un rango común de perfiles que no son ejecutivo ni desarrollo.
*/
function obtener_administrativos_mesa_servicio($conn)
{
    $sql = "SELECT id_empleado
            FROM tbl_empleados
            WHERE id_perfil IN (2, 3, 4, 5, 6)
               OR id_area = 8";

    return obtener_ids_desde_consulta($conn, $sql);
}

?>