<?php

namespace Leantime\Domain\Somoy\Hxcontrollers;

use Illuminate\Support\Facades\DB;
use Leantime\Core\Controller\HtmxController;
use Leantime\Domain\Auth\Models\Roles;

class Progress extends HtmxController
{
    protected static string $view = 'somoy::progress';

    public function get(): void
    {
        $userId = (int) session('userdata.id');
        $isAdmin = Roles::isAtLeast((string) session('userdata.role'), Roles::$admin);

        $query = DB::table('zp_tickets')->whereIn('type', ['task', 'story', 'bug']);
        if (! $isAdmin) {
            $query->where('editorId', (string) $userId);
        }

        $completed = (clone $query)->whereIn('status', [0, -1])->count();
        $pendingQuery = (clone $query)->whereNotIn('status', [0, -1]);
        $pending = (clone $pendingQuery)->count();
        $overdue = (clone $pendingQuery)
            ->whereNotNull('dateToFinish')
            ->where('dateToFinish', '<', now())
            ->count();

        $this->tpl->assign('isAdmin', $isAdmin);
        $this->tpl->assign('completed', $completed);
        $this->tpl->assign('pending', $pending);
        $this->tpl->assign('overdue', $overdue);
    }
}
