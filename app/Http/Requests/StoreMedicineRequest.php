<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicineRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; //Mindenki hozzáadhat Medicine-t a controller STORE funkció segítségével, ha az authorize funkció TRUE értéket ad vissza
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => ["required", "string", "unique:medicines,name"],
            "prescription" => ["boolean"],
            "effect" => ["required", "string"],
            "year" => ["integer", "min:0", "max:".now()->year]
        ];
    }

    //Hibaüzenetek személyreszabása
    public function messages() {
        return [
            "name.required" => "A név mező kitöltése kötelező",
            "name.unique" => "Az adott névvel már van gyógyszer az adatbázisban"
        ];
    }
}
