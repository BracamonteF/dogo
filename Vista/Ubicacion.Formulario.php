<?php
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR);

$MapperArticulo = new \Mappers\Articulo();

?>

<input type="hidden" name="fk_articulo" value="<?= isset($ObjetoCreado) ? $ObjetoCreado->getFk_articulo() : null; ?>">
<div class="form-row">
    <div class="form-group col-md-12">
        <label for="descripcion">Descripci&oacute;n</label>
        <input type="text" readonly name="descripcion" class="form-control" id="descripcion" aria-describedby="emailHelp" value="<?= isset($ObjetoCreado) ? htmlspecialchars($MapperArticulo->findDescripcionCompleta($ObjetoCreado->getFk_articulo())[0]["descripcioncompleta"]) : null; ?>" required>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label for="zona">Zona</label>
        <select id="zona" name="zona" class="form-control" aria-describedby="zonaHelp" required>
            <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
            <option value="A" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "A")) echo "selected"; ?>>A</option>
            <option value="B" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "B")) echo "selected"; ?>>B</option>
            <option value="C" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "C")) echo "selected"; ?>>C</option>
            <option value="D" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "D")) echo "selected"; ?>>D</option>
            <option value="E" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "E")) echo "selected"; ?>>E</option>
            <option value="F" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "F")) echo "selected"; ?>>F</option>
            <option value="G" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "G")) echo "selected"; ?>>G</option>
            <option value="H" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "H")) echo "selected"; ?>>H</option>
            <option value="I" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "I")) echo "selected"; ?>>I</option>
            <option value="J" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "J")) echo "selected"; ?>>J</option>
        </select>
    </div>
    <div class="form-group col-md-3">
        <label for="estanteria">Estanter&iacute;a</label>
        <select id="estanteria" name="estanteria" class="form-control" aria-describedby="estanteriaHelp" required>
            <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
            <option value="1" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "1")) echo "selected"; ?>>1</option>
            <option value="2" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "2")) echo "selected"; ?>>2</option>
            <option value="3" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "3")) echo "selected"; ?>>3</option>
            <option value="4" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "4")) echo "selected"; ?>>4</option>
            <option value="5" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "5")) echo "selected"; ?>>5</option>
            <option value="6" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "6")) echo "selected"; ?>>6</option>
            <option value="7" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "7")) echo "selected"; ?>>7</option>
            <option value="8" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "8")) echo "selected"; ?>>8</option>
            <option value="9" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "9")) echo "selected"; ?>>9</option>
            <option value="10" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "10")) echo "selected"; ?>>10</option>
            <option value="11" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "11")) echo "selected"; ?>>11</option>
            <option value="12" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "12")) echo "selected"; ?>>12</option>
            <option value="13" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "13")) echo "selected"; ?>>13</option>
            <option value="14" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "14")) echo "selected"; ?>>14</option>
            <option value="15" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "15")) echo "selected"; ?>>15</option>
            <option value="16" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "16")) echo "selected"; ?>>16</option>
            <option value="17" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "17")) echo "selected"; ?>>17</option>
            <option value="18" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "18")) echo "selected"; ?>>18</option>
            <option value="19" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "19")) echo "selected"; ?>>19</option>
            <option value="20" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "20")) echo "selected"; ?>>20</option>
            <option value="21" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "21")) echo "selected"; ?>>21</option>
            <option value="22" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "22")) echo "selected"; ?>>22</option>
            <option value="23" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "23")) echo "selected"; ?>>23</option>
            <option value="24" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "24")) echo "selected"; ?>>24</option>
            <option value="25" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstanteria() == "25")) echo "selected"; ?>>25</option>
        </select>
    </div>
    <div class="form-group col-md-3">
        <label for="estante">Estante</label>
        <select id="estante" name="estante" class="form-control" aria-describedby="estanteHelp" required>
            <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
            <option value="A" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstante() == "A")) echo "selected"; ?>>A</option>
            <option value="B" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstante() == "B")) echo "selected"; ?>>B</option>
            <option value="C" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstante() == "C")) echo "selected"; ?>>C</option>
            <option value="D" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstante() == "D")) echo "selected"; ?>>D</option>
            <option value="E" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstante() == "E")) echo "selected"; ?>>E</option>
            <option value="F" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstante() == "F")) echo "selected"; ?>>F</option>
            <option value="G" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstante() == "G")) echo "selected"; ?>>G</option>
            <option value="H" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstante() == "H")) echo "selected"; ?>>H</option>
            <option value="I" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstante() == "I")) echo "selected"; ?>>I</option>
            <option value="J" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getEstante() == "J")) echo "selected"; ?>>J</option>
        </select>
    </div>
    <div class="form-group col-md-3">
        <label for="posicion">Posici&oacute;n</label>
        <select id="posicion" name="posicion" class="form-control" aria-describedby="posicionHelp" required>
            <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
            <option value="1" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getPosicion() == "1")) echo "selected"; ?>>1</option>
            <option value="2" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getPosicion() == "2")) echo "selected"; ?>>2</option>
            <option value="3" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getPosicion() == "3")) echo "selected"; ?>>3</option>
            <option value="4" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getPosicion() == "4")) echo "selected"; ?>>4</option>
            <option value="5" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getPosicion() == "5")) echo "selected"; ?>>5</option>
            <option value="6" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getPosicion() == "6")) echo "selected"; ?>>6</option>
            <option value="7" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getPosicion() == "7")) echo "selected"; ?>>7</option>
            <option value="8" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getPosicion() == "8")) echo "selected"; ?>>8</option>
            <option value="9" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getPosicion() == "9")) echo "selected"; ?>>9</option>
            <option value="10" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getPosicion() == "10")) echo "selected"; ?>>10</option>
        </select>
    </div>
</div>

<div class="form-row">
    <input type="submit" class="btn btn-success" value="Confirmar" style="margin-right: 4; margin-left: 5;" />
    <a href="Ubicacion.Todo.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>
</div>