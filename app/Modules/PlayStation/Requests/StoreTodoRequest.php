<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreTodoRequest extends FormRequest
{
    /** @return array<string, array<string>> */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:1000'],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }
}
