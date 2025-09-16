<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistroTransporteRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
                'placarodaje' => 'required|min:1|max:11',
                'nrointerno' => 'required|min:1|max:11',
                'funcion_idfuncion' =>'required|min:1|max:11',
                'tipocombustible_idtipocombustible' => 'required|min:1|max:11',
                'situaciontransporte_idsituaciontransporte' => 'required|min:1|max:11',
                'grifos_idgrifos' => 'required|min:1|max:11',
                'cantidadcombustibleasignado' => 'required|min:1|max:11',
                'dotaciondiaria' => 'required|string',
                'tarjetamultiflota' => 'required|min:1|max:12',
                'chasis' =>     'required',
                'nrmotor' =>  'required',
                'inyectores' => 'required',
                'centimetroscubicos' => 'required',
                'imagen' => 'required',
                'cilindros' => 'required',
                'observacion' => 'required',
                'situaciontransportedetalle' => 'required'

        ];
    }
    public function messages()
    {
        return [
            'placarodaje' => 'El Placa Rodaje ',
            'nrointerno' => 'El Nº de Interno ',
            'funcion_idfuncion' => ' La Funcion ',
            'tipocombustible' => 'El tipo de combustible',
            'situaciontransporte' => 'La situacion de transporte ',
            'grifos_idgrifos' => 'Los grifos ',
            'cantidadcombustibleasignado' => 'La cantidad combustible',
            'dotaciondiaria' => 'La dotacion diaria es en decimal ejemplo 0,0 ',
            'tarjetamultiflota' => 'la Tarjeta Multiflota ',
            'chasis' => 'Nº chasis ',
            'nrmotor' => 'Nº motor ',
            'imagen' => 'Imagen de vehiculo',
            'inyectores' => 'Inyectores',
            'centimetroscubicos' => 'Centrimetros Cubicos',
            'cilindros' => 'El Cilindro',
            'observacion' => 'La Observacion ',
            'situaciontransportedetalle' => 'Los detalles situacion  ',

        ];
    }
}

