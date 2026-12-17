<?php

namespace Leantime\Domain\Somoy\Services;

use Illuminate\Support\Facades\DB;

class Workflow
{
    /**
     * Keep the board simple: To Do, In Progress, Under Review and Completed.
     * Archived remains available internally so old work is not deleted.
     */
    public static function labels(): array
    {
        return [
            3 => ['name' => 'To Do', 'class' => 'label-info', 'statusType' => 'NEW', 'kanbanCol' => true, 'sortKey' => 1],
            4 => ['name' => 'In Progress', 'class' => 'label-warning', 'statusType' => 'INPROGRESS', 'kanbanCol' => true, 'sortKey' => 2],
            2 => ['name' => 'Under Review', 'class' => 'label-warning', 'statusType' => 'INPROGRESS', 'kanbanCol' => true, 'sortKey' => 3],
            0 => ['name' => 'Completed', 'class' => 'label-success', 'statusType' => 'DONE', 'kanbanCol' => true, 'sortKey' => 4],
            -1 => ['name' => 'Archived', 'class' => 'label-default', 'statusType' => 'DONE', 'kanbanCol' => false, 'sortKey' => 5],
        ];
    }

    public function configureAllProjects(): void
    {
        foreach (DB::table('zp_projects')->pluck('id') as $projectId) {
            $this->configureProject((int) $projectId);
        }
    }

    public function configureProject(int $projectId): void
    {
        if ($projectId <= 0) {
            return;
        }

        DB::transaction(function () use ($projectId): void {
            // Move old default "Blocked" tasks into the required review stage.
            DB::table('zp_tickets')
                ->where('projectId', $projectId)
                ->where('status', 1)
                ->update(['status' => 2]);

            DB::table('zp_settings')->updateOrInsert(
                ['key' => 'projectsettings.'.$projectId.'.ticketlabels'],
                ['value' => serialize(self::labels())]
            );
        });
    }
}
