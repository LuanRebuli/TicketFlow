<?php

namespace App\Models;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use OwenIt\Auditing\Models\Audit as BaseAudit;

class Audit extends BaseAudit
{
    private const FIELD_LABELS = [
        'status' => 'o status',
        'priority' => 'a prioridade',
        'analyst_id' => 'o analista',
    ];

    public function humanReadable(): string
    {
        if ($this->event === 'created') {
            return 'abriu o chamado em '.$this->created_at->format('d/m/Y \à\s H:i');
        }

        $changes = [];

        foreach ($this->new_values as $field => $newValue) {
            if (! array_key_exists($field, self::FIELD_LABELS)) {
                continue;
            }

            $changes[] = sprintf(
                'alterou %s para \'%s\'',
                self::FIELD_LABELS[$field],
                $this->formatValue($field, $newValue)
            );
        }

        if ($changes === []) {
            return 'atualizou o chamado em '.$this->created_at->format('d/m/Y \à\s H:i');
        }

        return implode(', ', $changes).' em '.$this->created_at->format('d/m/Y \à\s H:i');
    }

    private function formatValue(string $field, mixed $value): string
    {
        return match ($field) {
            'status' => TicketStatus::from($value)->label(),
            'priority' => TicketPriority::from($value)->label(),
            'analyst_id' => $value ? (User::find($value)?->name ?? 'analista removido') : 'ninguém',
            default => (string) $value,
        };
    }
}
