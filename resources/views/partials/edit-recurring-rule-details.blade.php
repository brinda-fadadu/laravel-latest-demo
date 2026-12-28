<div class="row g-2 mt-3 recurring-details" id="recurring-details-section" 
     style="{{ isset($event) && $event->is_recurring ? '' : 'display: none;' }}">
    <div class="col-12">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fa fa-repeat"></i>
                    Event Recurrence Details
                </h6>
                <button type="button" class="btn btn-sm btn-outline-light" onclick="editRecurrence();">
                    <i class="fa fa-edit"></i>
                    Modify
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="badge bg-secondary mb-2">Frequency</span>
                            <div class="recurring-frequency">
                                <p class="mb-1">
                                    <strong>Repeats:</strong> 
                                    <span id="repeat-every-display"></span>
                                </p>
                                {{-- <p class="mb-1">
                                    <strong>Interval:</strong> 
                                    <span id="repeat-interval-display"></span>
                                </p> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!-- Yearly Options Display -->
                        <div class="yearly-options-display" style="display: none;">
                            <span class="badge bg-success mb-2">Yearly Pattern</span>
                            <div id="yearly-pattern-display"></div>
                        </div>
                        
                        <!-- Monthly Options Display -->
                        <div class="monthly-options-display" style="display: none;">
                            <span class="badge bg-warning mb-2">Monthly Pattern</span>
                            <div id="monthly-pattern-display"></div>
                        </div>
                        
                        <!-- Weekly Options Display -->
                        <div class="weekly-options-display" style="display: none;">
                            <span class="badge bg-info mb-2">Weekly Pattern</span>
                            <div id="weekly-pattern-display"></div>
                        </div>
                        
                        <!-- Daily Options Display -->
                        <div class="daily-options-display" style="display: none;">
                            <span class="badge bg-dark mb-2">Daily Pattern</span>
                            <div id="daily-pattern-display">
                                <p class="mb-1">Repeats every <span id="daily-interval-display"></span> day(s)</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr class="my-3">
                
                <div class="row">
                    <div class="col-12">
                        <span class="badge bg-danger mb-2">End Condition</span>
                        <div id="end-condition-display"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get display elements
    const yearlyOptionsDisplay = document.querySelector('.yearly-options-display');
    const monthlyOptionsDisplay = document.querySelector('.monthly-options-display');
    const weeklyOptionsDisplay = document.querySelector('.weekly-options-display');
    const dailyOptionsDisplay = document.querySelector('.daily-options-display');
    
    function getFormValues() {
        const repeatEvery = document.getElementById('repeat_every')?.value || 'day';
        
        return {
            repeat_every: repeatEvery,
            yearly: {
                mode: document.querySelector('input[name="yearly_mode"]:checked')?.value || 'on',
                on_month: document.getElementById('yearly_on_month')?.value || 1,
                on_day: document.getElementById('yearly_on_day')?.value || 1,
                ordinal: document.getElementById('yearly_ordinal')?.value || 'first',
                weekday: document.getElementById('yearly_weekday')?.value || 'monday',
                on_the_month: document.getElementById('yearly_on_the_month')?.value || 1,
                end_type: document.getElementById('end_type_yearly')?.value || 'never',
                end_after: document.getElementById('end_after_yearly')?.value || 5,
                end_on_date: document.getElementById('end_on_date_yearly')?.value || ''
            },
            monthly: {
                type: document.querySelector('input[name="monthly_type"]:checked')?.value || 'on',
                day: document.getElementById('monthly_day')?.value || 1,
                ordinal: document.getElementById('monthly_ordinal')?.value || 'first',
                day_of_week: document.getElementById('monthly_day_of_week')?.value || 'monday',
                end_type: document.getElementById('end_type')?.value || 'never',
                end_after: document.getElementById('end_after_occurrences')?.value || 5,
                end_on_date: document.getElementById('end_on_date')?.value || ''
            },
            weekly: {
                days: Array.from(document.querySelectorAll('input[name="weekly_days[]"]:checked')).map(cb => cb.value),
                end_type: document.getElementById('end_type_weekly')?.value || 'never',
                end_after: document.getElementById('end_after_weekly')?.value || 5,
                end_on_date: document.getElementById('end_on_date_weekly')?.value || ''
            },
            daily: {
                interval: document.getElementById('repeat_every_daily')?.value || 1,
                end_type: document.getElementById('end_type_daily')?.value || 'never',
                end_after: document.getElementById('end_after_occurrences_daily')?.value || 5,
                end_on_date: document.getElementById('end_on_date_daily')?.value || ''
            }
        };
    }
    
    function displayRecurringDetails() {
        const formValues = getFormValues();
        
        // Display frequency info
        displayFrequency(formValues);
        
        // Hide all pattern displays first
        hideAllPatternDisplays();
        
        // Show relevant pattern based on repeat_every value
        switch(formValues.repeat_every) {
            case 'year':
                displayYearlyPattern(formValues.yearly);
                break;
            case 'month':
                displayMonthlyPattern(formValues.monthly);
                break;
            case 'week':
                displayWeeklyPattern(formValues.weekly);
                break;
            case 'day':
                displayDailyPattern(formValues.daily);
                break;
        }
        
        // Display end condition
        displayEndCondition(formValues);
    }
    
    function hideAllPatternDisplays() {
        yearlyOptionsDisplay.style.display = 'none';
        monthlyOptionsDisplay.style.display = 'none';
        weeklyOptionsDisplay.style.display = 'none';
        dailyOptionsDisplay.style.display = 'none';
    }
    
    function displayFrequency(formValues) {
        const repeatEveryDisplay = document.getElementById('repeat-every-display');
        const repeatIntervalDisplay = document.getElementById('repeat-interval-display');
        
        if (repeatEveryDisplay) {
            const frequency = ucfirst(formValues.repeat_every);
            repeatEveryDisplay.textContent = frequency;
        }
        
        if (repeatIntervalDisplay) {
            let interval = 1;
            let unit = formValues.repeat_every;
            
            if (formValues.repeat_every === 'day') {
                interval = formValues.daily.interval;
            }
            
            repeatIntervalDisplay.textContent = `Every ${interval} ${unit}${interval > 1 ? 's' : ''}`;
        }
    }
    
    function displayYearlyPattern(yearly) {
        yearlyOptionsDisplay.style.display = 'block';
        const patternDisplay = document.getElementById('yearly-pattern-display');
        
        let html = '';
        
        if (yearly.mode === 'on') {
            const month = getMonthName(yearly.on_month);
            const day = yearly.on_day;
            html += `<p class="mb-1"><strong>On:</strong> ${month} ${day}</p>`;
        } else if (yearly.mode === 'on_the') {
            const ordinal = ucfirst(yearly.ordinal);
            const weekday = ucfirst(yearly.weekday);
            const month = getMonthName(yearly.on_the_month);
            html += `<p class="mb-1"><strong>On the:</strong> ${ordinal} ${weekday} of ${month}</p>`;
        }
        
        if (patternDisplay) {
            patternDisplay.innerHTML = html;
        }
    }
    
    function displayMonthlyPattern(monthly) {
        monthlyOptionsDisplay.style.display = 'block';
        const patternDisplay = document.getElementById('monthly-pattern-display');
        
        let html = '';
        
        if (monthly.type === 'on') {
            html += `<p class="mb-1"><strong>On day:</strong> ${monthly.day} of the month</p>`;
        } else if (monthly.type === 'on_the') {
            const ordinal = ucfirst(monthly.ordinal);
            const weekday = ucfirst(monthly.day_of_week);
            html += `<p class="mb-1"><strong>On the:</strong> ${ordinal} ${weekday} of the month</p>`;
        }
        
        if (patternDisplay) {
            patternDisplay.innerHTML = html;
        }
    }
    
    function displayWeeklyPattern(weekly) {
        weeklyOptionsDisplay.style.display = 'block';
        const patternDisplay = document.getElementById('weekly-pattern-display');
        
        let html = '<p class="mb-1"><strong>On:</strong> ';
        
        if (weekly.days.length > 0) {
            const dayBadges = weekly.days.map(day => 
                `<span class="badge bg-secondary me-1">${ucfirst(day)}</span>`
            ).join('');
            html += dayBadges;
        } else {
            html += '<span class="text-muted">No days selected</span>';
        }
        
        html += '</p>';
        
        if (patternDisplay) {
            patternDisplay.innerHTML = html;
        }
    }
    
    function displayDailyPattern(daily) {
        dailyOptionsDisplay.style.display = 'block';
        const intervalDisplay = document.getElementById('daily-interval-display');
        if (intervalDisplay) {
            intervalDisplay.textContent = daily.interval;
        }
    }
    
    function displayEndCondition(formValues) {
        const endConditionDisplay = document.getElementById('end-condition-display');
        const repeatEvery = formValues.repeat_every;
        
        // Get end rule based on frequency type
        let endRule = null;
        switch(repeatEvery) {
            case 'year':
                endRule = {
                    type: formValues.yearly.end_type,
                    after: formValues.yearly.end_after,
                    on: formValues.yearly.end_on_date
                };
                break;
            case 'month':
                endRule = {
                    type: formValues.monthly.end_type,
                    after: formValues.monthly.end_after,
                    on: formValues.monthly.end_on_date
                };
                break;
            case 'week':
                endRule = {
                    type: formValues.weekly.end_type,
                    after: formValues.weekly.end_after,
                    on: formValues.weekly.end_on_date
                };
                break;
            case 'day':
                endRule = {
                    type: formValues.daily.end_type,
                    after: formValues.daily.end_after,
                    on: formValues.daily.end_on_date
                };
                break;
        }
        
        let html = '';
        
        if (endRule) {
            if (endRule.type === 'never') {
                html = '<p class="mb-0"><i class="fa fa-infinity text-success"></i> <strong>Never ends</strong></p>';
            } else if (endRule.type === 'after') {
                const after = endRule.after || 0;
                html = `<p class="mb-0"><i class="fa fa-calendar-times text-warning"></i> <strong>After:</strong> ${after} occurrence${after != 1 ? 's' : ''}</p>`;
            } else if (endRule.type === 'on') {
                const date = endRule.on ? formatDate(endRule.on) : 'No date set';
                html = `<p class="mb-0"><i class="fa fa-calendar-check text-info"></i> <strong>On:</strong> ${date}</p>`;
            }
        } else {
            html = '<p class="mb-0 text-muted">No end condition specified</p>';
        }
        
        if (endConditionDisplay) {
            endConditionDisplay.innerHTML = html;
        }
    }
    
    function getMonthName(monthNumber) {
        const months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        return months[monthNumber - 1] || 'January';
    }
    
    function ucfirst(str) {
        if (!str) return '';
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
    
    function formatDate(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric' 
        });
    }
    
    // Add event listeners to form elements to update display in real-time
    function addFormListeners() {
        const formElements = [
            'repeat_every', 'yearly_on_month', 'yearly_on_day', 'yearly_ordinal', 
            'yearly_weekday', 'yearly_on_the_month', 'end_type_yearly', 'end_after_yearly', 
            'end_on_date_yearly', 'monthly_day', 'monthly_ordinal', 'monthly_day_of_week', 
            'end_type', 'end_after_occurrences', 'end_on_date', 'end_type_weekly', 
            'end_after_weekly', 'end_on_date_weekly', 'repeat_every_daily', 'end_type_daily', 
            'end_after_occurrences_daily', 'end_on_date_daily'
        ];
        
        formElements.forEach(elementId => {
            const element = document.getElementById(elementId);
            if (element) {
                element.addEventListener('change', displayRecurringDetails);
            }
        });
        
        // Add listeners for radio buttons
        const radioButtons = document.querySelectorAll('input[name="yearly_mode"], input[name="monthly_type"]');
        radioButtons.forEach(radio => {
            radio.addEventListener('change', displayRecurringDetails);
        });
        
        // Add listeners for checkboxes
        const checkboxes = document.querySelectorAll('input[name="weekly_days[]"]');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', displayRecurringDetails);
        });
    }
    
    // Initialize display and add listeners
    setTimeout(() => {
        displayRecurringDetails();
        addFormListeners();
    }, 100);
});

function editRecurrence() {
    // Function to handle edit button click
    $('#recurring-rule').modal('show');
}
</script>