<?PHP

namespace Cruda;

class DateHandler{

    static function dmyTOymd($Fecha_ymd) {
        return date('Y-m-d', strtotime(str_replace('/','-',$Fecha_ymd)));
    }

    static function ymdTOdmy($Fecha_dmy) {
        return date('d/m/Y', strtotime(str_replace('-','/',$Fecha_dmy)));
    }

    static function fechaActualMenosTreinta() {
        return date('Y-m-d', strtotime('-30 day', strtotime(date('d-m-Y'))));
    }

    static function fechaActual() {
        return date('Y-m-d');
    }
}