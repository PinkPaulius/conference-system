<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConferenceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // No auth check in SD1
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'speakers'    => ['required', 'string', 'max:255'],
            'date'        => ['required', 'date'],   // YYYY-MM-DD
            'time'        => ['required'],           // HH:MM (basic check)
            'address'     => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Custom validation messages (optional).
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required'       => 'Pavadinimas yra privalomas.',
            'description.required' => 'Aprašymas yra privalomas.',
            'speakers.required'    => 'Lektoriai yra privalomi.',
            'date.required'        => 'Data yra privaloma.',
            'date.date'            => 'Data turi būti tinkamo formato.',
            'time.required'        => 'Laikas yra privalomas.',
            'address.required'     => 'Adresas yra privalomas.',
        ];
    }
}
