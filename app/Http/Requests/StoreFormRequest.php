<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Stevebauman\Purify\Facades\Purify;

class FormularioSolicitudRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'solicitante' => 'nullable|string|max:300',
            'nombre_apellido' => 'nullable|string|max:300',
            'identificacion' => 'nullable|string|max:191',
            'direccion' => 'nullable|string|max:191',
            'telefono' => 'nullable|string|max:191',
            'correo_electronico' => 'nullable|email|max:191',
            'motivo' => 'nullable|string|max:191',
            'quien' => 'nullable|string|max:191',
            'departamento' => 'nullable|string|max:191',
            'municipio' => 'nullable|string|max:191',
            'razon_social' => 'nullable|string|max:191',
            'nit' => 'nullable|string|max:191',
            'dirigido' => 'nullable|string|max:191',
            'direccion_beneficiario' => 'nullable|string|max:191',
            'telefono_beneficiario' => 'nullable|string|max:191',
            'correo_beneficiario' => 'nullable|email|max:191',
            'politicas' => 'nullable|string|max:191',
            'medio_pago' => 'nullable|string|max:191',
            'pago_verificado' => 'nullable|string|max:191',
            'observaciones' => 'nullable|string',
            'municipio_beneficiario' => 'nullable|string|max:192',
            'departamento_beneficiario' => 'nullable|string|max:192',
            'cantidad_arboles' => 'nullable|integer',
            'fecha_expedicion' => 'nullable|string|max:192',
            'usuario_id' => 'nullable|integer|unsigned',
            'arbol_id' => 'nullable|integer|unsigned',
            'trato' => 'nullable|string|max:192',
            'manifestacion' => 'nullable|string|max:192',
            'identificacion_facturar' => 'nullable|string|max:192',
            'nombre_facturar' => 'nullable|string|max:192',
            'correo_facturar' => 'nullable|email|max:192',
            'direccion_facturar' => 'nullable|string|max:192',
            'telefono_facturar' => 'nullable|string|max:192',
            'ciudad_facturar' => 'nullable|string|max:192',
            'estado' => 'nullable|in:En proceso,Finalizado,vacio',
            'trato_donante' => 'nullable|string|max:192',
            'obsequio' => 'nullable|string|max:192',
            'imagen_postal' => 'nullable|string|max:192',
            'conector' => 'nullable|string|max:192',
            'trato_dolinete' => 'nullable|string|max:192',
        ];
    }

    public function validated()
    {
        $data = parent::validated();
        
        // Sanitizar los campos de texto
        $fields_to_clean = [
            'solicitante', 'nombre_apellido', 'identificacion', 'direccion', 'telefono', 'correo_electronico',
            'motivo', 'quien', 'departamento', 'municipio', 'razon_social', 'nit', 'dirigido',
            'direccion_beneficiario', 'telefono_beneficiario', 'correo_beneficiario', 'politicas',
            'medio_pago', 'pago_verificado', 'observaciones', 'municipio_beneficiario', 'departamento_beneficiario',
            'fecha_expedicion', 'trato', 'manifestacion', 'identificacion_facturar', 'nombre_facturar',
            'correo_facturar', 'direccion_facturar', 'telefono_facturar', 'ciudad_facturar', 'trato_donante',
            'obsequio', 'imagen_postal', 'conector', 'trato_dolinete'
        ];
        
        foreach ($fields_to_clean as $field) {
            if (isset($data[$field])) {
                $data[$field] = Purify::clean($data[$field]);
            }
        }
        
        return $data;
    }
}

