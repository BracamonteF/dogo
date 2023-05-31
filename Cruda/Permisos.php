<?php

namespace Cruda;

setlocale(LC_TIME, 'es_AR.utf8');

/**
 *
 * Clase para almacenar los permisos de sistema.
 * Debe coincidir con la bd.
 *
 */
class Permisos {

    const ACCESO_A_SISTEMA = 7;
    const CARGAR_ENTRADAS = 10;
    const VER_ENTRADAS = 11;
    const CARGAR_SALIDAS = 12;
    const VER_SALIDAS = 13;
    const REPORTE_MENSUAL_SALIDAS_POR_DESTINO = 14;
    const CAMBIO_DE_DISTRITO_RG_SC = 15;
    const VER_REPORTES = 16;
    const SOLO_VER_ENTRADAS = 17;
    const SOLO_VER_SALIDAS = 18;
    const ABM_NOMENCLADOR = 19;
    const ABM_PROVEEDORES = 20;
    const ABM_UNIDAD_DE_MEDIDA = 21;
    const ABM_TIPOS_DE_COMPROBANTE = 22;
    const ABM_DESTINATARIOS = 23;
}
