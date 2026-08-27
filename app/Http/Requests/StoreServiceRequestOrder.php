<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequestOrder extends FormRequest
{
    // Wajib true agar pengunjung tanpa login/anonim diizinkan mengirim form
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_id'     => 'nullable|exists:services,id',
            'client_name'    => 'required|string|max:100',
            'client_contact' => 'required|string|max:100', // WA / Email
            'project_title'  => 'required|string|max:150',
            'description'    => 'required|string|max:2000',
            'budget_range'   => 'nullable|string|max:50',
            'deadline'       => 'nullable|date',
            'attachment_url' => 'nullable|url',
        ];
    }

    // (Opsional) Kustomisasi pesan error dalam Bahasa Indonesia
    public function messages(): array
    {
        return [
            'client_name.required'    => 'Nama wajib diisi.',
            'client_contact.required' => 'Nomor WhatsApp atau Email wajib dicantumkan agar tim kami bisa menghubungi Anda.',
            'project_title.required'  => 'Judul atau topik proyek wajib diisi.',
            'description.required'    => 'Deskripsi kebutuhan proyek wajib dijelaskan.',
        ];
    }
}