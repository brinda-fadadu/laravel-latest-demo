<?php

namespace App\Http\Controllers\Admin\Activity;

use App\Http\Controllers\BaseController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends BaseController
{
    public function index(?Request $request, ?string $type = null): View
    {
        $search     = $request->input('search');
        $from       = $request->input('from', Carbon::now()->startOfYear()->format('Y-m-d'));
        $to         = $request->input('to', Carbon::now()->format('Y-m-d'));
        $dateType   = $request->input('date_type', 'this_year');
        $actorId    = $request->input('actor_id', 'all');
        $logType    = $request->input('log_type', 'all');

        $actors = Activity::query()
            ->groupBy('causer_id')
            ->get();

        $logTypes = Activity::query()
            ->groupBy('log_name')
            ->get('log_name');

        $activities = Activity::latest()
            ->filterByDateRange($dateType, $request)
            ->when($actorId && $actorId !== 'all', function ($query) use ($actorId) {
                $query->where('causer_id', $actorId);
            })
            ->when($logType && $logType !== 'all', function ($query) use ($logType) {
                $query->where('log_name', $logType);
            })
            // ->search($search)
            ->paginate(10);

        return view('admin-views.activity.list', [
            'activities' => $activities,
            'logTypes' => $logTypes,
            'type' => $type,
            'date_type' => $dateType,
            'from' => $from,
            'to' => $to,
            'search' => $search,
            'actor_id' => $actorId === 'all' ? 'all' : (int) $actorId,
            'log_type' => $logType === 'all' ? 'all' : $logType,
            'actors' => $actors,
        ]);
    }

    public function show(Activity $activity): View
    {
        return view('admin-views.activity.show', [
            'activity' => $activity,
        ]);
    }
}
