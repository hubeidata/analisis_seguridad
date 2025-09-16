<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistroFamiliarRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
               
                'cip' =>     'required',
                'nombres' =>  'required',
                'apellido_paterno' => 'required|min:1|max:200',
                // 'apellido_materno' => 'required|min:1|max:200',
                'tipo_familia_id' => 'required',
                'dni' => 'required|min:1|max:11',
                'sexo' => 'required',
                'vive' => 'required'

        ];
    }
    public function messages()
    {
        return [
            'cip' => 'Escribir tu cip ',
            'nombres' => 'Escribir tu nombre ',
            'apellido_paterno' => 'Escribir tu apellido paterno',
            // 'apellido_materno' => 'Escribir tu apellido materno',
            'tipo_familia_id' => 'escribe tu dni',
            'dni' => 'escribe tu dni',
            'sexo' => 'escribe tu dni',
            'vive' => 'escribe tu dni  ',

        ];
    }
}

