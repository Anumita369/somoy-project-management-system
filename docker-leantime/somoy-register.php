<?php

use Leantime\Core\Events\EventDispatcher;
use Illuminate\Support\Facades\DB;
use Leantime\Domain\Auth\Models\Roles;
use Leantime\Domain\Projects\Events\ProjectCreated;
use Leantime\Domain\Somoy\Services\Workflow;
use Leantime\Domain\Tickets\Events\TicketAssigned;
use Leantime\Domain\Widgets\Models\Widget;

EventDispatcher::add_filter_listener('leantime.domain.auth.template.userInvite.welcomeText', function ($content, $params) {
    $language = app()->make(\Leantime\Core\Language::class);
    return $language->__('text.welcome_to_leantime_content');
});

EventDispatcher::add_filter_listener('leantime.domain.auth.template.userInvite2.welcomeText', function ($content, $params) {
    $language = app()->make(\Leantime\Core\Language::class);
    return $language->__('text.welcome_to_leantime_content');
});

EventDispatcher::add_filter_listener('leantime.domain.auth.template.userInvite3.welcomeText', function ($content, $params) {
    $language = app()->make(\Leantime\Core\Language::class);
    return $language->__('text.welcome_to_leantime_content');
});

EventDispatcher::add_filter_listener('leantime.domain.auth.template.userInvite4.welcomeText', function ($content, $params) {
    $language = app()->make(\Leantime\Core\Language::class);
    return $language->__('text.welcome_to_leantime_content');
});

EventDispatcher::add_filter_listener('leantime.domain.auth.template.userInvite5.welcomeText', function ($content, $params) {
    $language = app()->make(\Leantime\Core\Language::class);
    return $language->__('text.welcome_to_leantime_content');
});

EventDispatcher::add_filter_listener('leantime.domain.auth.*.belowWelcomeText', function ($content, $params) {
    $quotes = [];
    $quotes[] = '"Plan clearly, work calmly, and keep every important task in one place."<br /><br />- Somoy Workspace';
    $quotes[] = '"A focused workspace makes progress easier to see and easier to share."<br /><br />- Somoy User';
    $quotes[] = '"Simple planning, clear ownership, and steady progress."<br /><br />- Project Team';

    return '<div class="socialProofContent"><i>'.$quotes[rand(0, 2)].'</i></div>';
});

EventDispatcher::add_event_listener(ProjectCreated::class, function (ProjectCreated $event) {
    app()->make(Workflow::class)->configureProject($event->projectId);
});

// Employees may update their own work, but only an administrator may assign work to someone else.
EventDispatcher::add_event_listener(TicketAssigned::class, function (TicketAssigned $event) {
    if (Roles::isAtLeast((string) session('userdata.role'), Roles::$admin) || $event->assignedToSelf) {
        return;
    }

    $restoreAssignee = $event->previousAssigneeId ?? (int) session('userdata.id');
    DB::table('zp_tickets')
        ->where('id', $event->ticketId)
        ->update(['editorId' => $restoreAssignee > 0 ? (string) $restoreAssignee : null]);
});

EventDispatcher::add_filter_listener('leantime.domain.widgets.services.widgets.*', function (array $widgets) {
    $widgets['somoyProgress'] = app()->make(Widget::class, [
        'id' => 'somoyProgress',
        'name' => 'Somoy progress summary',
        'description' => 'Completed, pending and overdue task counts',
        'widgetUrl' => BASE_URL.'/hx/somoy/progress/get',
        'gridHeight' => 10,
        'gridWidth' => 12,
        'gridMinHeight' => 6,
        'gridMinWidth' => 6,
        'gridX' => 0,
        'gridY' => 7,
        'alwaysVisible' => true,
        'noTitle' => true,
        'fixed' => false,
    ]);

    return $widgets;
});

EventDispatcher::add_filter_listener('leantime.domain.widgets.services.widgets.*', function (array $widgets, array $params) {
    $availableWidgets = $params['availableWidgets'] ?? [];
    if (isset($availableWidgets['somoyProgress'])) {
        $widgets['somoyProgress'] = $availableWidgets['somoyProgress'];
    }

    return $widgets;
});
