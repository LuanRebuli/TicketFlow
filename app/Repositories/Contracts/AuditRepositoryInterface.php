<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface AuditRepositoryInterface
{
    public function recentActivity(int $limit): Collection;
}
