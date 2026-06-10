<!-- Modal -->
<div class="modal fade" id="modal_editar_seguimiento" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Editar Seguimiento</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formulario_editar_seguimiento" name="formulario_editar_seguimiento" class="form-horizontal"
                      enctype="multipart/form-data" method="POST" action="{{ route('actualizar_seguimiento') }}">
                    @csrf
                    <input type="hidden" id="historial_id" name="seguimiento_id" required>
                    <div class="form-group">
                        <label for="fecha_edit">Fecha</label>
                        <input type="date" class="form-control" id="fecha_edit" name="fecha" required>
                        @error('fecha')
                        <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div id="imagen_actual"></div>
                    <div class="form-group">
                        <label for="imagen">Foto</label>
                        <input type="file" class="form-control" id="imagen" name="imagen">
                        @error('imagen')
                        <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-primary saveBtn" id="saveBtn" value="create">Actualizar Seguimiento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- <script>
// Función para abrir el modal y llenar los campos con los valores actuales
function openEditModal(seguimiento) {
    $('#historial_id').val(seguimiento.id);
    $('#fecha_edit').val(seguimiento.fecha);
    $('#imagen_actual').html(
        '<h3 style="text-align:center">Imagen Actual</h3><br><img style="width: 30%; display: block; margin: auto;" class="box" src="/storage/' + seguimiento.imagen + '" alt="Imagen Actual" />');
    $('#modal_editar_seguimiento').modal('show');
}

// Ejemplo de uso: abrir el modal al hacer clic en el botón de editar
$(document).on('click', '.editBtn', function() {
    var seguimiento = $(this).data('seguimiento');
    openEditModal(seguimiento);
});

// Validar el formulario antes de enviarlo
$('#formulario_editar_seguimiento').on('submit', function(event) {
    var isValid = true;
    $(this).find('input[required]').each(function() {
        if ($(this).val() === '') {
            isValid = false;
            alert('Existen campos vacíos que no permiten el envío del formulario');
            return false;
        }
    });
    if (!isValid) {
        event.preventDefault();
    }
});

// Actualizar la tabla sin duplicaciones
function dibujarTabla(data) {
    $('#example').DataTable().destroy();
    $('#example').html(data);
    $('#example').dataTable({
        "scrollX": true,
        "responsive": true
    });
    $('#example').DataTable().draw();
}

// Event listener for the edit button
$('body').on('click', '.editar', function() {
    var seguimiento_id = $(this).data("id");
    $('#formulario_editar_seguimiento').trigger("reset");
    $('#modal_editar_seguimiento').modal('show');
    var url = "{{ route('historial.index') }}" + '/' + seguimiento_id + '/edit';
    $('#imagen_actual').html('');
    $.get(url, function(data) {
        $('#fecha_edit').val(data.fecha);
        $('#historial_id').val(data.id);
        $('#imagen_actual').append(
            `<h3 style="text-align:center">Imagen Actual</h3><br><img style="width: 30%; display: block; margin: auto;" class="box" src="/storage/seguimiento/miniatura/${data.imagen}" alt="imagen_actual" title="">`
        );
    });
});
</script> -->
