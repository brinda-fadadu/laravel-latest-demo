<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'seller_id', 'title', 'description', 'event_date', 'event_time', 'location', 'latitude', 'longitude', 'thumbnail', 'banner', 'privacy', 'recurring_rule', 'is_recurring','timezone'
    ];

    protected $casts = [
        'recurring_rule' => 'array',
        'is_recurring'   => 'boolean',
    ];

    protected $appends = ['next_recurring_date', 'effective_date', 'next_recurring_date_formatted','admin_event_time'];

    public function seller()
    {
        return $this->belongsTo(Seller::class, 'seller_id', 'id');
    }
    public function userInterests()
    {
        return $this->belongsToMany(User::class, 'event_user_interests', 'event_id', 'user_id');
    }

    public function scopeActiveWithRecurring($query)
    {
        return $query->where(function ($q) {
            $q->where(function ($subQuery) {
                $subQuery->where('is_recurring', false)
                        ->where('event_date', '>=', Carbon::now()->toDateString());
            })->orWhere(function ($subQuery) {
                $subQuery->where('is_recurring', true);
            });
        });
    }


    public static function filterActiveRecurring($events)
    {
        return $events->filter(function ($event) {
            if (!$event->is_recurring) {
                return Carbon::parse($event->event_date)->gte(Carbon::now()->startOfDay());
            }

            $nextDate = $event->getNextRecurringDate();
            return $nextDate && $nextDate->gte(Carbon::now()->startOfDay());
        });
    }

    protected function dateFormatted(): Attribute
    {
        if($this->timezone){
            return Attribute::make(get: fn($value) => Carbon::parse($this->event_date)->setTimezone($this->timezone)->format('F d, Y'));
        }
        return Attribute::make(get: fn($value) => Carbon::parse($this->event_date)->format('F d, Y'));
    }

    public function getAdminEventTimeAttribute()
    {
        $date = $this->attributes['event_date'] ?? null;
        $time = $this->attributes['event_time'] ?? null;
        $timezone = $this->attributes['timezone'] ?? 'UTC';

        if ($date && $time) {
            return Carbon::parse("$date $time")->setTimezone($timezone);
        }

        return null;
    }
    
    public function getEffectiveDateAttribute()
    {
        if ($this->is_recurring) {
            $nextDate = $this->getNextRecurringDate();
            return $nextDate ? $nextDate->toDateString() : $this->getOriginal('event_date');
        }
        return $this->getOriginal('event_date');
    }


    protected function nextRecurringDate(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->getNextRecurringDate()
        );
    }

    protected function nextRecurringDateFormatted(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                $nextDate = $this->getNextRecurringDate();
                return $nextDate ? $nextDate->format('F d, Y') : null;
            }
        );
    }

    public function getNextRecurringDate($fromDate = null)
    {
        if (!$this->is_recurring || !$this->recurring_rule) {
            return Carbon::parse($this->event_date);
        }

        $fromDate = $fromDate ? Carbon::parse($fromDate) : Carbon::now();
        $baseDate = Carbon::parse($this->event_date);
        $rule = $this->recurring_rule;

        switch ($rule['repeat_every']) {
            case 'day':
                return $this->getNextDailyDate($baseDate, $fromDate, $rule['daily']);

            case 'week':
                return $this->getNextWeeklyDate($baseDate, $fromDate, $rule['weekly']);

            case 'month':
                return $this->getNextMonthlyDate($baseDate, $fromDate, $rule['monthly']);

            case 'year':
                return $this->getNextYearlyDate($baseDate, $fromDate, $rule['yearly']);

            default:
                return $baseDate;
        }
    }

    private function getNextDailyDate($baseDate, $fromDate, $dailyRule)
    {
        $interval = $dailyRule['repeat_every_daily'] ?? 1;
        $nextDate = $baseDate->copy();

        while ($nextDate->lt($fromDate)) {
            $nextDate->addDays($interval);
        }

        return $this->checkEndCondition($nextDate, $baseDate, $dailyRule['end']);
    }

    private function getNextWeeklyDate($baseDate, $fromDate, $weeklyRule)
    {
        $days = $weeklyRule['days'] ?? [];
        $interval = $weeklyRule['repeat_interval'] ?? 1;

        if (empty($days)) {
            return $baseDate;
        }

        // Map day abbreviations to Carbon constants
        $dayMap = [
            'sun' => 0, 'mon' => 1, 'tue' => 2, 'wed' => 3,
            'thu' => 4, 'fri' => 5, 'sat' => 6
        ];

        $nextDate = $fromDate->copy()->startOfDay();
        $found = false;
        $attempts = 0; // Prevent infinite loop

        while (!$found && $attempts < 366) { // Check for up to a year
            $currentDayOfWeek = $nextDate->dayOfWeek;
            $currentDayAbbr = array_search($currentDayOfWeek, $dayMap);

            if (in_array($currentDayAbbr, $days) && $nextDate->gte($fromDate)) {
                $found = true;
                break;
            }

            $nextDate->addDay();
            $attempts++;
        }

        return $found ? $this->checkEndCondition($nextDate, $baseDate, $weeklyRule['end']) : null;
    }

    private function getNextMonthlyDate($baseDate, $fromDate, $monthlyRule)
    {
        $type = $monthlyRule['type'] ?? 'on';
        $nextDate = $fromDate->copy()->startOfDay();

        if ($type === 'on') {
            $dayOfMonth = $monthlyRule['on_day'] ?? $baseDate->day;

            // Set to the target day of current month
            $nextDate->day($dayOfMonth);

            // If the date has passed this month, move to next month
            if ($nextDate->lt($fromDate)) {
                $nextDate->addMonth()->day($dayOfMonth);
            }

        } else if ($type === 'on_the') {
            $ordinal = $monthlyRule['on_the']['ordinal'] ?? 'first';
            $weekday = $monthlyRule['on_the']['weekday'] ?? 'monday';

            $nextDate = $this->getOrdinalWeekdayOfMonth($nextDate, $ordinal, $weekday);

            if ($nextDate->lt($fromDate)) {
                $nextDate = $this->getOrdinalWeekdayOfMonth($nextDate->addMonth(), $ordinal, $weekday);
            }
        }

        return $this->checkEndCondition($nextDate, $baseDate, $monthlyRule['end']);
    }

    private function getNextYearlyDate($baseDate, $fromDate, $yearlyRule)
    {
        $mode = $yearlyRule['mode'] ?? 'on';
        $nextDate = $fromDate->copy();

        if ($mode === 'on') {
            $month = $yearlyRule['on']['month'] ?? $baseDate->month;
            $day = $yearlyRule['on']['day'] ?? $baseDate->day;

            $nextDate->month($month)->day($day);

            // If the date has passed this year, move to next year
            if ($nextDate->lt($fromDate)) {
                $nextDate->addYear();
            }

        } else if ($mode === 'on_the') {
            $ordinal = $yearlyRule['on_the']['ordinal'] ?? 'first';
            $weekday = $yearlyRule['on_the']['weekday'] ?? 'monday';
            $month = $yearlyRule['on_the']['month'] ?? $baseDate->month;

            $nextDate->month($month);
            $nextDate = $this->getOrdinalWeekdayOfMonth($nextDate, $ordinal, $weekday);

            if ($nextDate->lt($fromDate)) {
                $nextDate = $this->getOrdinalWeekdayOfMonth($nextDate->addYear()->month($month), $ordinal, $weekday);
            }
        }

        return $this->checkEndCondition($nextDate, $baseDate, $yearlyRule['end']);
    }

    private function getOrdinalWeekdayOfMonth($date, $ordinal, $weekday)
    {
        $weekdayMap = [
            'sunday' => 0, 'monday' => 1, 'tuesday' => 2, 'wednesday' => 3,
            'thursday' => 4, 'friday' => 5, 'saturday' => 6
        ];

        $targetWeekday = $weekdayMap[$weekday] ?? 1;
        $date = $date->copy()->startOfMonth();

        if ($ordinal === 'last') {
            return $date->endOfMonth()->previous($targetWeekday);
        }

        $ordinalMap = ['first' => 1, 'second' => 2, 'third' => 3, 'fourth' => 4];
        $occurrence = $ordinalMap[$ordinal] ?? 1;

        return $date->nthOfMonth($occurrence, $targetWeekday);
    }

    private function checkEndCondition($nextDate, $baseDate, $endRule)
    {
        $endType = $endRule['type'] ?? 'never';

        switch ($endType) {
            case 'never':
                return $nextDate;

            case 'after':
                $maxOccurrences = $endRule['after'] ?? 5;
                $daysBetween = $baseDate->diffInDays($nextDate);

                if ($daysBetween > ($maxOccurrences * 30)) { // Rough estimate
                    return null;
                }
                return $nextDate;

            case 'on':
                $endDate = $endRule['on'] ? Carbon::parse($endRule['on']) : null;
                if ($endDate && $nextDate->gt($endDate)) {
                    return null;
                }
                return $nextDate;

            default:
                return $nextDate;
        }
    }

    public function getRecurringDatesInRange($startDate, $endDate, $limit = 10)
    {
        $dates = [];
        $currentDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);

        while (count($dates) < $limit && $currentDate->lte($endDate)) {
            $nextDate = $this->getNextRecurringDate($currentDate);

            if (!$nextDate || $nextDate->gt($endDate)) {
                break;
            }

            $dates[] = $nextDate->copy();
            $currentDate = $nextDate->addDay();
        }

        return $dates;
    }
}
