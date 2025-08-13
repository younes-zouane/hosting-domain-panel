<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'client_id'      => ['required', 'exists:clients,id'],
            'service_id'     => ['required', 'exists:services,id'],
            'renew_type' => 'required|in:annual,mensual,trimestre',
            'name'           => ['required', 'string', 'max:255'],
            'date_creation'  => ['required', 'date'],
            'date_renew'     => ['required', 'date'],
            'paid'           => ['boolean'],
            'action'         => ['required', 'in:Renewed,Cancelled'],
            'subtype' => 'nullable|string|max:255',
        ];
    }
}
