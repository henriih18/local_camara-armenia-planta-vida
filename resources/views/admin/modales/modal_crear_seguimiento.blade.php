<!-- Modal -->
<div class="modal fade" id="modal_crear_seguimiento" role="dialog">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">


            </div>
            <div class="modal-body">

                <form id="formulario_crear_seguimiento" name="formulario_crear_seguimiento" class="form-horizontal"
                    method="POST" action="{{ route('crear_seguimiento') }}" enctype="multipart/form-data">
                    @csrf

                    <input value="{{ $solicitud_id }}" id="seguimiento_id" name="seguimiento_id">

                    <div class="form-group">
                        <label for="fecha">Fecha</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" required>
                        @error('fecha')
                        <div>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="imagen">Foto</label>
                        <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
                        @error('imagen')
                        <div>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-primary saveBtn" id="saveBtn" value="create">Enviar
                            Seguimiento</button>
                    </div>
                </form>


            </div>

        </div>

    </div>
</div>