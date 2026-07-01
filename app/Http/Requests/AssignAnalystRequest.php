<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignAnalystRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Ticket $ticket */
        $ticket = $this->route('ticket');

        return $this->user()->can('assignAnalyst', $ticket);
    }

    public function rules(): array
    {
        return [
            'analyst_id' => ['nullable', 'uuid', Rule::exists('users', 'id')->where('role', 'analista')],
        ];
    }
}
