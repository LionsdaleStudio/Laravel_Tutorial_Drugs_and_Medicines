<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMedicineRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => ["required", "string", "unique:medicines,name," . $this->medicine->id], //unique:táblaneve,oszlopneve,melyikIDlehetugyanaz
            //"name" => ["required", "string", Rule::unique("medicines", "name")->ignore($this->medicine->id) ], 
            "prescription" => ["boolean"],
            "effect" => ["required", "string"],
            "year" => ["integer", "min:0", "max:" . now()->year]
        ];
    }
}
