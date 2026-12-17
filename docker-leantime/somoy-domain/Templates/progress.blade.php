<div class="tw-grid tw-grid-cols-1 sm:tw-grid-cols-3 tw-gap-3 tw-p-4">
    <div class="tw-rounded-lg tw-border tw-border-gray-200 tw-bg-white tw-p-4">
        <div class="tw-text-sm tw-text-gray-500">Completed</div>
        <div class="tw-mt-1 tw-text-2xl tw-font-semibold tw-text-green-700">{{ $completed }}</div>
    </div>
    <div class="tw-rounded-lg tw-border tw-border-gray-200 tw-bg-white tw-p-4">
        <div class="tw-text-sm tw-text-gray-500">Pending</div>
        <div class="tw-mt-1 tw-text-2xl tw-font-semibold tw-text-blue-700">{{ $pending }}</div>
    </div>
    <div class="tw-rounded-lg tw-border tw-border-gray-200 tw-bg-white tw-p-4">
        <div class="tw-text-sm tw-text-gray-500">Overdue</div>
        <div class="tw-mt-1 tw-text-2xl tw-font-semibold tw-text-red-700">{{ $overdue }}</div>
    </div>
</div>
<div class="tw-px-4 tw-pb-3 tw-text-xs tw-text-gray-500">
    {{ $isAdmin ? 'Showing all project tasks' : 'Showing your assigned tasks' }}
</div>
