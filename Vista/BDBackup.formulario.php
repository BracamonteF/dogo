<?php \Cruda\SessionManager::checkPermisoRedirect(\Cruda\PermisosSistema::SUPER_ADMIN);?>
<p>¿Que bases de datos quiere utilizar?</p>
<div class="form-group">
    <input type="checkbox" id="maindb" name="maindb">
    <label for="maindb"> Base de datos principal del sistema</label><br>

    <input type="checkbox" id="userdb" name="userdb">
    <label for="userdb"> Base de datos de usuarios</label><br>

    <input type="checkbox" id="logsdb" name="logsdb">
    <label for="logsdb"> Base de datos de logs</label><br>

    
</div>
<p>¿Que desea hacer con ellas?</p>
<div class="form-group">
    <input type="radio" id="dump" name="opcion_bd" value="dump">
    <label for="dump">Guardar Bases de datos</label><br>
    <input type="radio" id="restore" name="opcion_bd" value="restore">
    <label for="restore">Restaurar Bases de datos</label><br>
</div>

<input type="submit" class="btn btn-success" value="Confirmar" />