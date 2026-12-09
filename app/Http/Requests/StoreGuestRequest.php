<?php

namespace App\Http\Requests;

use App\Models\Guest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGuestRequest extends FormRequest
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
        $event = $this->route('event');

        return [
            'name' => ['required', 'string', 'max:255'],
            'identity_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('guests', 'identity_number')
                    ->where(fn ($query) => $query->where('event_id', $event->id)),
            ],
            'institution' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(Guest::CATEGORIES)],
            'phone' => ['required', 'string', 'min:8', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'identity_number' => 'NIM/NIP/ID',
            'institution' => 'instansi/asal',
            'category' => 'kategori',
            'phone' => 'nomor HP',
            'message' => 'pesan/kesan',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'identity_number.unique' => 'NIM/NIP/ID ini sudah tercatat pada kegiatan ini.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka, spasi, tanda +, -, atau kurung.',
        ];
    }
}
