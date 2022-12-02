<?PHP

namespace Cruda;

class DateHandler{

    const FORMATO_DMY = 'd/m/Y';
    const FORMATO_YMD = 'Y-m-d';

    static function convertDmyTOymd($fechaDmy) {
        return date(self::FORMATO_YMD, strtotime(str_replace('/','-',$fechaDmy)));
    }

    static function convertYmdTOdmy($fechaYmd) {
        return date(self::FORMATO_DMY, strtotime(str_replace('-','/',$fechaYmd)));
    }

    static function getFechaMesVencido($formatoFecha) {
        return date($formatoFecha, strtotime('-30 day', strtotime(date(self::FORMATO_YMD))));
    }

    static function getFechaActual($formatoFecha) {
        return date($formatoFecha);
    }

}