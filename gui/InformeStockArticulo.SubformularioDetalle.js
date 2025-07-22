var list = new Array;

function removerLinea(id) {
    $("#formRow_" + id).remove();
    const index = list.indexOf(parseInt(id));
    if (index > -1) {
        list.splice(index, 1);
    }
}

$(function () {
    $("#fk_articulo").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "Movimiento.AjaxDetalle.php",
                type: "POST",
                data: {
                    deposito: $("#fk_deposito").val(),
                    term: request.term
                },
                success: function(data) {
                    if (typeof data === "string") {
                        try {
                            data = JSON.parse(data);
                        } catch (e) {
                            response([]);
                            return;
                        }
                    }
                    if (Array.isArray(data) && data.length > 0) {
                        var mappedData = data.map(function(item) {
                            return {
                                id: item.id,
                                value: item.label,
                                label: item.label,
                                stock: item.stock,
                                zona: item.zona,
                                estanteria: item.estanteria,
                                estante: item.estante,
                                posicion: item.posicion,
                                unidad: item.unidad
                            };
                        });
                        response(mappedData);
                    } else {
                        response([]);
                    }
                },
                error: function() {
                    response([]);
                }
            });
        },
        minLength: 1,
        response: function(event, ui) {
            if (ui.content && ui.content.length === 1) {
                var input = document.getElementById("fk_articulo");
                new Promise(function(resolve) {
                    resolve();
                }).then(function() {
                    input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 40 }));
                    input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 13 }));
                });
            }
        },
        select: function (event, ui) {
            if (list.indexOf(ui.item.id) === -1) { // evitar duplicados
                var linea = '<td>';
                linea += '<input type="hidden" name="fk_articulo[]" value="' + ui.item.id + '" />';
                linea += ui.item.label + '</td>';
                linea += '<td style="text-align: center;">';
                linea += '<a href="#" onclick="removerLinea(' + ui.item.id + '); return false;"> <i class="btn btn-danger oi oi-circle-x"> </i></a>';
                linea += '</td>';

                $("#tBody").append('<tr id="formRow_' + ui.item.id + '">' + linea + '</tr>');
                list.push(ui.item.id);
            }
            this.value = ""; // limpiar input después de agregar
            return false;
        }
    });
});

$(function () {
    $("#fk_articulo_stock").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "Movimiento.AjaxDetalle.php",
                type: "POST",
                data: {
                    deposito: $("#fk_deposito").val(),
                    term: request.term
                },
                success: function(data) {
                    if (typeof data === "string") {
                        try {
                            data = JSON.parse(data);
                        } catch (e) {
                            response([]);
                            return;
                        }
                    }
                    if (Array.isArray(data) && data.length > 0) {
                        var mappedData = data.map(function(item) {
                            return {
                                id: item.id,
                                value: item.label,
                                label: item.label,
                                stock: item.stock,
                                zona: item.zona,
                                estanteria: item.estanteria,
                                estante: item.estante,
                                posicion: item.posicion,
                                unidad: item.unidad
                            };
                        });
                        response(mappedData);
                    } else {
                        response([]);
                    }
                },
                error: function() {
                    response([]);
                }
            });
        },
        minLength: 1,
        response: function(event, ui) {
            if (ui.content && ui.content.length === 1) {
                var input = document.getElementById("fk_articulo_stock");
                new Promise(function(resolve) {
                    resolve();
                }).then(function() {
                    input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 40 }));
                    input.dispatchEvent(new KeyboardEvent("keydown", { keyCode: 13 }));
                });
            }
        },
        select: function (event, ui) {
            if (list.indexOf(ui.item.id) === -1) {
                var linea = '<td>';
                linea += '<input type="hidden" name="fk_articulo[]" value="' + ui.item.id + '" />';
                linea += ui.item.label + '</td>';
                linea += '<td style="text-align: center;">';
                linea += '<a href="#" onclick="removerLinea(' + ui.item.id + '); return false;"> <i class="btn btn-danger oi oi-circle-x"> </i></a>';
                linea += '</td>';

                $("#tBody").append('<tr id="formRow_' + ui.item.id + '">' + linea + '</tr>');
                list.push(ui.item.id);
            }
            this.value = ""; 
            return false;
        }
    });
});
