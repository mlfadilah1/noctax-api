<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool 
    { 
        return true; // Wajib true agar pengunjung anonim bisa mengirim pesan
    }

    public function rules(): array 
    {
        return [
            'sender_name'    => 'required|string|max:100',
            'sender_contact' => 'required|string|max:100',
            'subject'        => 'required|string|max:150',
            'message'        => 'required|string|max:2000',
        ];
    }
}