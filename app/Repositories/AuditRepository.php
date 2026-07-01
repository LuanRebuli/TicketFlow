<?php

namespace App\Repositories;

use App\Models\Audit;
use App\Repositories\Contracts\AuditRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class AuditRepository implements AuditRepositoryInterface
{
    public function recentActivity(int $limit): Collection
    {
        return Audit::query()
            ->with(['user', 'auditable'])
            ->latest()
            ->limit($limit)
            ->get();
    }
}
