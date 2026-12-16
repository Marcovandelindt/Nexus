<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'cover' => ['nullable', 'image', 'max:10240'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999.99'],
            'np_communication_id' => ['nullable', 'string', 'max:30', 'regex:/^NPWR[0-9A-Z_]+$/i'],
            'is_hidden' => ['boolean'],
        ];
    }
}
