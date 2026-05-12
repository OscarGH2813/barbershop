<?php

namespace App\Http\Requests\Appointment;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // La Policy verifica que sea un cliente
    }

    public function rules(): array
    {
        return [
            'barber_id'  => ['required', 'integer', 'exists:barbers,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'starts_at'  => ['required', 'date', 'after:now'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'starts_at.after' => 'La fecha de la cita debe ser en el futuro.',
            'barber_id.exists'=> 'El barbero seleccionado no existe.',
            'service_id.exists'=> 'El servicio seleccionado no existe.',
        ];
    }
}
