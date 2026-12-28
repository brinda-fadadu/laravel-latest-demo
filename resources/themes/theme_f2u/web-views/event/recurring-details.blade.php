
<div class="recurring-details" style="margin-bottom: 15px;">
    @if($event->is_recurring)
        @php
            $recurringRules = $event->recurring_rule;
            $repeatInterval = $recurringRules['repeat_interval'] ?? 1;
            $repeatEvery = $recurringRules['repeat_every'] ?? 'day';
        @endphp
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">
                    <i class="fa fa-repeat"></i>
                    Event Recurrence Details
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="badge bg-secondary mb-2">Frequency</span>
                            <p class="mb-1">
                                <strong>Repeats:</strong> 
                                {{ ucfirst($repeatEvery) }}
                            </p>
                            
                                <p class="mb-1">
                                    <strong>Every:</strong> {{ $repeatEvery }}{{ $repeatInterval > 1 ? 's' : '' }}
                                </p>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        @if($repeatEvery === 'year')
                            <span class="badge bg-success mb-2">Yearly Pattern</span>
                            @php $yearly = $recurringRules['yearly'] ?? []; @endphp
                            @if(isset($yearly['mode']) && $yearly['mode'] === 'on' && isset($yearly['on']))
                                <p class="mb-1">
                                    <strong>On:</strong> 
                                    {{ DateTime::createFromFormat('!m', $yearly['on']['month'] ?? 1)->format('F') }} 
                                    {{ $yearly['on']['day'] ?? 1 }}
                                </p>
                            @elseif(isset($yearly['mode']) && $yearly['mode'] === 'on_the' && isset($yearly['on_the']))
                                <p class="mb-1">
                                    <strong>On the:</strong> 
                                    {{ ucfirst($yearly['on_the']['ordinal'] ?? 'first') }} 
                                    {{ ucfirst($yearly['on_the']['weekday'] ?? 'monday') }} of 
                                    {{ DateTime::createFromFormat('!m', $yearly['on_the']['month'] ?? 1)->format('F') }}
                                </p>
                            @endif
                        @endif
                        
                        @if($repeatEvery === 'month')
                            <span class="badge bg-warning mb-2">Monthly Pattern</span>
                            @php $monthly = $recurringRules['monthly'] ?? []; @endphp
                            @if(isset($monthly['type']) && $monthly['type'] === 'on' && isset($monthly['on_day']))
                                <p class="mb-1">
                                    <strong>On day:</strong> {{ $monthly['on_day'] }} of the month
                                </p>
                            @elseif(isset($monthly['type']) && $monthly['type'] === 'on_the' && isset($monthly['on_the']))
                                <p class="mb-1">
                                    <strong>On the:</strong> 
                                    {{ ucfirst($monthly['on_the']['ordinal'] ?? 'first') }} 
                                    {{ ucfirst($monthly['on_the']['weekday'] ?? 'monday') }} of the month
                                </p>
                            @endif
                        @endif
                        
                        @if($repeatEvery === 'week')
                            <span class="badge bg-info mb-2">Weekly Pattern</span>
                            <p class="mb-1"><strong>On:</strong></p>
                            @php
                                $weekly = $recurringRules['weekly'] ?? [];
                                $weeklyDays = $weekly['days'] ?? [];
                                $dayNames = [
                                    'mon' => 'Monday',
                                    'tue' => 'Tuesday', 
                                    'wed' => 'Wednesday',
                                    'thu' => 'Thursday',
                                    'fri' => 'Friday',
                                    'sat' => 'Saturday',
                                    'sun' => 'Sunday'
                                ];
                            @endphp
                            @if(!empty($weeklyDays))
                                @foreach($weeklyDays as $day)
                                    <span class="badge bg-secondary me-1">{{ $dayNames[$day] ?? ucfirst($day) }}</span>
                                @endforeach
                            @else
                                <span class="text-muted">No days selected</span>
                            @endif
                        @endif
                        
                        @if($repeatEvery === 'day')
                            <span class="badge bg-dark mb-2">Daily Pattern</span>
                            @php $daily = $recurringRules['daily'] ?? []; @endphp
                            <p class="mb-1">
                                Repeats every {{ $daily['repeat_every_daily'] ?? 1 }} day(s)
                            </p>
                        @endif
                    </div>
                </div>
                
                <hr class="my-3">
                
                <div class="row">
                    <div class="col-12">
                        <span class="badge bg-danger mb-2">End Condition</span>
                        @php
                            $endRule = null;
                            switch($repeatEvery) {
                                case 'year':
                                    $endRule = $recurringRules['yearly']['end'] ?? [];
                                    break;
                                case 'month':
                                    $endRule = $recurringRules['monthly']['end'] ?? [];
                                    break;
                                case 'week':
                                    $endRule = $recurringRules['weekly']['end'] ?? [];
                                    break;
                                case 'day':
                                    $endRule = $recurringRules['daily']['end'] ?? [];
                                    break;
                            }
                            $endType = $endRule['type'] ?? 'never';
                            $endAfter = $endRule['after'] ?? null;
                            $endOnDate = $endRule['on'] ?? null;
                        @endphp
                        
                        @if($endType === 'never')
                            <p class="mb-0">
                                <i class="fa fa-infinity text-success"></i> 
                                <strong>Never ends</strong>
                            </p>
                        @elseif($endType === 'after' && $endAfter)
                            <p class="mb-0">
                                <i class="fa fa-calendar-times text-warning"></i> 
                                <strong>After:</strong> {{ $endAfter }} occurrence{{ $endAfter != 1 ? 's' : '' }}
                            </p>
                        @elseif($endType === 'on' && $endOnDate)
                            <p class="mb-0">
                                <i class="fa fa-calendar-check text-info"></i> 
                                <strong>On:</strong> {{ \Carbon\Carbon::parse($endOnDate)->format('M j, Y') }}
                            </p>
                        @else
                            <p class="mb-0 text-muted">No end condition specified</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>