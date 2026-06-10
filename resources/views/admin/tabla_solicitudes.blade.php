<table id="example" class="table table-striped table-bordered" style="width:100%; overflow: auto; position: relative;">
    <thead>
        <tr>
            <th>Acciones</th>
            <th>Estado</th>
            <th>Id</th>
            <th>Gestion</th>
            <th>Creacion</th>
            <th>pago</th>
            <th>Motivo</th>
            <th>Arbolito</th>
            <th>tipo</th>
            <th>Nombre</th>
            <th>Identificacion</th>
            <th>Direccion</th>
            <th>Telefono</th>
            <th>Correo</th>
            <th>Fallecido</th>
            <th>Dirigido a</th>
            <th>Direccion</th>
            <th>Telefono</th>
            <th>Municipio Dol</th>
            <th>Departamento Dol</th>
            <th>Observaciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($solicitudes as $solicitud)

        <?php $color = ""; ?>

        @if($solicitud->estado == 'En proceso')
            <?php $color = "#f5d782"; ?>

        @elseif($solicitud->estado == '')
            <?php $color = "#ffffff"; ?>

        @elseif($solicitud->estado == 'Finalizado' && $solicitud->pago_verificado == 'Si')
            <?php $color = "#a2ed98"; ?>

        @elseif($solicitud->estado == 'Finalizado' && ($solicitud->pago_verificado == 'No' ||
        $solicitud->pago_verificado == 'vacio'))
            <?php $color = "#f3bcbc"; ?>

        @endif

        <tr style="background: {{$color}}" id="pintar_estado_{{$solicitud->id}}">
            <td>
                <a href="javascript:void(0)" data-toggle="tooltip" data-id="{{$solicitud->id}}"
                    data-original-title="Edit" class="btn btn-info btn-sm editar">Editar</a>
                <a href="{{ route('generar_pdf', $solicitud->id) }}" data-toggle="tooltip" data-id="{{$solicitud->id}}"
                    data-original-title="Bono" class="btn btn-success btn-sm pdf_bono">Bono</a>
                @if($solicitud->motivo != 'lanzamiento')
                    <a href="{{ route('ver_carta', $solicitud->id) }}" data-toggle="tooltip" data-id="{{$solicitud->id}}"
                    data-original-title="Bono" class="btn btn-warning btn-sm">Ver Carta</a>
                @endif

                @if($solicitud->motivo == 'Condolencias')

                <a href="{{ route('sobre_carta',$solicitud->id)}}" data-toggle="tooltip"  data-id="{{$solicitud->id}}" data-original-title="Bono" class=" btn btn-success btn-sm pdf_bono">Sobre doliente</a>
                <!-- En tu vista -->
                @endif
                
                <a href="{{ route('ver_historial', $solicitud->id) }}" data-toggle="tooltip"
                    data-id="{{$solicitud->id}}" data-original-title="Bono" class="btn btn-primary btn-sm">Ver
                    Historial</a>
            </td>

            <td>
                <select onchange="getEstado(this);" size="1" id="{{$solicitud->id}}" name="estado">
                    <option value='vacio' @if($solicitud->estado == 'vacio') selected @endif></option>
                    <option value="En proceso" @if($solicitud->estado == 'En proceso') selected @endif>En proceso
                    </option>
                    <option value="Finalizado" @if($solicitud->estado == 'Finalizado') selected @endif>Finalizado
                    </option>
                </select>
            </td>

            <td>{{$solicitud->id}}</td>
            <td>
                @if(!is_null($solicitud->usuario) && isset($solicitud->usuario->name))
                    {{$solicitud->usuario->name}}
                @else
                    Web
                @endif
            </td>

            <?php
                setlocale(LC_TIME, "spanish");
                $mi_fecha = $solicitud->created_at;            
                $mes = date("d-m-Y", strtotime($mi_fecha));        
                $Dia = date("d", strtotime($mi_fecha));    
                $Mes = strftime("%B", strtotime($mes));
                $Anio = strftime("%Y", strtotime($mes));
            ?>

            <td>Creado el {{$Dia}} de {{$Mes}} del {{$Anio}}</td>

            <td>
                <select onchange="getval(this);" size="1" id="{{$solicitud->id}}" name="verificar_pago">
                    <option value="vacio" @if($solicitud->pago_verificado == ' ') selected @endif></option>
                    <option value="Si" @if($solicitud->pago_verificado == 'Si') selected @endif>Si</option>
                    <option value="No" @if($solicitud->pago_verificado == 'No') selected @endif>No</option>
                </select>
            </td>

            <td>{{$solicitud->motivo}}</td>
            <td>
                <select onchange="getArbol(this);" size="1">
                    <option selected value="NA,{{$solicitud->id}}">Elija un arbol</option>
                    @foreach($arboles as $arbol)
                        @if(isset($solicitud->arbol->titulo) && $solicitud->arbol->titulo == $arbol->titulo)
                            <option selected value="{{$arbol->id}},{{$solicitud->id}}">{{$arbol->titulo}}</option>
                        @else
                            <option value="{{$arbol->id}},{{$solicitud->id}}">{{$arbol->titulo}}</option>
                        @endif
                    @endforeach
                </select>
            </td>

            <td>{{$solicitud->solicitante}}</td>

            @if($solicitud->solicitante == 'pn')
                <td>{{$solicitud->nombre_apellido}}</td>
                <td>{{$solicitud->identificacion}}</td>
            @endif

            @if($solicitud->solicitante == 'pj')
                <td>{{$solicitud->razon_social}}</td>
                <td>{{$solicitud->nit}}</td>
            @endif

            <td>{{$solicitud->direccion}}</td>
            <td>{{$solicitud->telefono}}</td>
            <td>{{$solicitud->correo_electronico}}</td>
            <td>{{$solicitud->quien}}</td>
            <td>{{$solicitud->dirigido}}</td>
            <td>{{$solicitud->direccion_beneficiario}}</td>
            <td>{{$solicitud->telefono_beneficiario}}</td>
            <td>{{$solicitud->municipio_beneficiario}}</td>
            <td>{{$solicitud->departamento_beneficiario}}</td>
            <td>{{$solicitud->observaciones}}</td>

        </tr>
    @endforeach
    </tbody>
</table>