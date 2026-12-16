<?php

declare(strict_types=1);

namespace App\Modules\PlayStation\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SyncRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'cookie' => ['required', 'string', 'min:10'],
        ];
    }
}
