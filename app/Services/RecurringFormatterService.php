<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class RecurringFormatterService
{
    public function generateDateTitle(array $rules, string $repeatEvery, $event): ?string
    {
        $tz = session('user_timezone', 'UTC');

        $nextDate = Carbon::parse($event->effectiveDate)->setTimezone($tz);
        $today    = Carbon::now($tz);

        return match ($repeatEvery) {
            'day'   => $this->formatDailyRecurringRule($rules['daily'] ?? [], $nextDate, $today),
            'week'  => $this->formatWeeklyRecurringRule($rules['weekly'] ?? [], $nextDate),
            'month' => $this->formatMonthlyRecurringRule($rules['monthly'] ?? [], $nextDate),
            'year'  => $this->formatYearlyRecurringRule($rules['yearly'] ?? [], $nextDate),
            default => null,
        };
    }

    private function formatDailyRecurringRule(array $dayData, CarbonInterface $nextDate, CarbonInterface $today): string
    {
        $repeatInterval = $dayData['repeat_every_daily'] ?? 1;

        $message = $repeatInterval == 1
            ? "Occurs every day"
            : "Occurs every {$repeatInterval} days";

        $daysDiff = $today->diffInDays($nextDate, false);

        return $message . $this->formatRelativeDay($daysDiff, $nextDate, $today);
    }

    private function formatWeeklyRecurringRule(array $weekData, CarbonInterface $nextDate): string
    {
        $days = $weekData['days'] ?? [];
        $message = "Occurs weekly on " . $this->formatWeekdays($days);

        $end = $weekData['end']['type'] ?? null;

        if ($end === "after") {
            $count = $weekData['end']['after'] ?? 1;
            $weekday = end($days) ?: 'mon';
            $lastDate = $this->getLastWeekdayOccurrence($weekday, $count, $nextDate->format('M d, Y'));
            $message .= ", till {$lastDate}";

        } elseif ($end === "on") {
            $message .= ", till " . Carbon::parse($weekData['end']['on'])->format('M d, Y');
        }

        return $message;
    }

    private function formatMonthlyRecurringRule(array $monthData, CarbonInterface $nextDate): string
    {
        $messageDay = "";

        if (($monthData['type'] ?? null) === 'on_the') {
            $messageDay = ($monthData['on_the']['ordinal'] ?? '') . ' ' . ($monthData['on_the']['weekday'] ?? '');
        }

        if (($monthData['type'] ?? null) === 'on') {
            $messageDay = $monthData['on_day']  . 'th' . ' of every month';
        }

        $message = "Occurs monthly on {$messageDay}";

        $end = $monthData['end']['type'] ?? null;

        if ($end === "after" && ($monthData['type'] ?? null) === 'on_the') {
            $weekday = $monthData['on_the']['weekday'] ?? 'mon';
            $count   = $monthData['end']['after'] ?? 1;
            $lastDate = $this->getLastWeekdayOccurrence($weekday, $count, $nextDate->format('M d, Y'));
            $message .= ", till {$lastDate}";

        } elseif ($end === "on") {
            $message .= ", till " . Carbon::parse($monthData['end']['on'])->format('M d, Y');
        } elseif($end === "after") {
            $endDate = Carbon::parse($monthData['end']['on'])->addMonthsNoOverflow($monthData['end']['after']);
            $message .= ", till " . $endDate->format('M d, Y');
        }

        return $message;
    }

    private function formatYearlyRecurringRule(array $yearData, CarbonInterface $nextDate): string
    {
        $messageDay = "";

        if (($yearData['mode'] ?? null) === 'on_the') {
            $messageDay = ($yearData['on_the']['ordinal'] ?? '') . ' ' . ($yearData['on_the']['weekday'] ?? '');
        }

        if (($yearData['mode'] ?? null) === 'on') {
            $month = Carbon::now()
                ->startOfYear()
                ->addMonthsNoOverflow($yearData['on']['month'] - 1)
                ->format('F');

            $messageDay = $yearData['on']['day'] . 'th of every ' . $month;
        }

        $message = "Occurs yearly on {$messageDay}";

        $end = $yearData['end']['type'] ?? null;

        if ($end === "after" && ($yearData['mode'] ?? null) === 'on_the') {
            $weekday = $yearData['on_the']['weekday'] ?? 'mon';
            $count   = $yearData['end']['after'] ?? 1;
            $lastDate = $this->getLastWeekdayOccurrence($weekday, $count, $nextDate->format('M d, Y'));
            $message .= ", till {$lastDate}";

        } elseif ($end === "on") {
            $message .= ", till " . Carbon::parse($yearData['end']['on'])->format('M d, Y');
        }

        return $message;
    }

    private function formatRelativeDay(int $daysDiff, CarbonInterface $nextDate, CarbonInterface $today): string
    {
        if ($daysDiff === 0) {
            return " (Today)";
        }

        if ($daysDiff === 1) {
            return " (Tomorrow)";
        }

        if ($daysDiff > 1) {
            return " (in {$daysDiff} days)";
        }

        // Past event
        return "";
    }


    public function formatWeekdays(array $days): string
    {
        $full = array_map(fn ($d) => $this->normalizeWeekday(strtolower($d)) ?? ucfirst($d), $days);

        return match (count($full)) {
            0 => '',
            1 => $full[0],
            2 => "{$full[0]} and {$full[1]}",
            default => implode(', ', array_slice($full, 0, -1)) . ' and ' . end($full),
        };
    }


    public function getLastWeekdayOccurrence(string $weekday, int $occurrences, string $startDate): string
    {
        $target = $this->normalizeWeekday(strtolower($weekday)) ?? ucfirst($weekday);

        $start = Carbon::parse($startDate);

        // Move forward to the first target weekday
        while ($start->format('l') !== $target) {
            $start->addDay();
        }

        // Add (occurrences - 1) weeks to get last
        return $start->clone()->addWeeks(max(0, $occurrences - 1))->format('M d, Y');
    }

    public function normalizeWeekday(string $day): string
    {
        $day = strtolower(trim($day));

        $map = [
            'mon' => 'Monday',
            'monday' => 'Monday',
            'tue' => 'Tuesday',
            'tues' => 'Tuesday',
            'tuesday' => 'Tuesday',
            'wed' => 'Wednesday',
            'weds' => 'Wednesday',
            'wednesday' => 'Wednesday',
            'thu' => 'Thursday',
            'thur' => 'Thursday',
            'thurs' => 'Thursday',
            'thursday' => 'Thursday',
            'fri' => 'Friday',
            'friday' => 'Friday',
            'sat' => 'Saturday',
            'saturday' => 'Saturday',
            'sun' => 'Sunday',
            'sunday' => 'Sunday',
        ];

        return $map[$day] ?? ucfirst($day);
    }
}
