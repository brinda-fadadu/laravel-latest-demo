@if($event->is_recurring && $event->recurring_rule)
<div class="row g-2 mt-3">
    <div class="col-12">
        <div class="card border-info">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fa fa-repeat"></i>
                    Recurring Rule Details
                </h6>
                <button type="button" class="btn btn-sm btn-outline-light" onclick="$('#recurring-rule').modal('show');">
                    <i class="fa fa-edit"></i>
                    Edit
                </button>
            </div>
            <div class="card-body" id="recurring-details-body">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const recurringRule = @json($event->recurring_rule);
    
    function populateRecurringDetails() {
        const detailsBody = document.getElementById('recurring-details-body');
        if (!detailsBody || !recurringRule) return;
        
        let html = '';
        
        html += '<div class="row">';
        html += '<div class="col-md-6">';
        html += '<div class="mb-3">';
        html += '<span class="badge badge-primary mb-2">Frequency</span>';
        html += '<p class="mb-1">';
        html += '<strong>Repeat Every:</strong> ';
        html += '<span>' + (recurringRule.repeat_interval || 1) + '</span> ';
        html += '<span>' + ucfirst(recurringRule.repeat_every || 'day') + '(s)</span>';
        html += '</p>';
        html += '</div>';
        html += '</div>';
        html += '<div class="col-md-6" id="pattern-details">';
        html += '</div>';
        html += '</div>';
        html += '<div class="row">';
        html += '<div class="col-12">';
        html += '<hr class="my-2">';
        html += '<div class="mb-2">';
        html += '<span class="badge badge-danger mb-2">End Condition</span>';
        html += '<div id="end-condition">';
        html += '</div>';
        html += '</div>';
        html += '</div>';
        html += '</div>';
        
        detailsBody.innerHTML = html;
        
        populatePatternDetails();
        populateEndCondition();
    }
    
    function populatePatternDetails() {
        const patternDetails = document.getElementById('pattern-details');
        const repeatEvery = recurringRule.repeat_every;
        
        let patternHtml = '';
        
        switch(repeatEvery) {
            case 'year':
                patternHtml = generateYearlyPattern();
                break;
            case 'month':
                patternHtml = generateMonthlyPattern();
                break;
            case 'week':
                patternHtml = generateWeeklyPattern();
                break;
            case 'day':
                patternHtml = generateDailyPattern();
                break;
        }
        
        patternDetails.innerHTML = patternHtml;
    }
    
    function generateYearlyPattern() {
        const yearly = recurringRule.yearly || {};
        let html = '<div class="mb-3"><span class="badge badge-success mb-2">Yearly Pattern</span>';
        
        if (yearly.mode === 'on') {
            const month = yearly.on?.month || 1;
            const day = yearly.on?.day || 1;
            const monthName = getMonthName(month);
            html += '<p class="mb-1"><strong>On:</strong> ' + monthName + ' ' + day + '</p>';
        } else if (yearly.mode === 'on_the') {
            const ordinal = yearly.on_the?.ordinal || '';
            const weekday = yearly.on_the?.weekday || '';
            const month = yearly.on_the?.month || 1;
            const monthName = getMonthName(month);
            html += '<p class="mb-1"><strong>On the:</strong> ' + ucfirst(ordinal) + ' ' + ucfirst(weekday) + ' of ' + monthName + '</p>';
        }
        
        html += '</div>';
        return html;
    }
    
    function generateMonthlyPattern() {
        const monthly = recurringRule.monthly || {};
        let html = '<div class="mb-3"><span class="badge badge-warning mb-2">Monthly Pattern</span>';
        
        if (monthly.type === 'on') {
            const day = monthly.on_day || 1;
            html += '<p class="mb-1"><strong>On day:</strong> ' + day + ' of the month</p>';
        } else if (monthly.type === 'on_the') {
            const ordinal = monthly.on_the?.ordinal || '';
            const weekday = monthly.on_the?.weekday || '';
            html += '<p class="mb-1"><strong>On the:</strong> ' + ucfirst(ordinal) + ' ' + ucfirst(weekday) + ' of the month</p>';
        }
        
        html += '</div>';
        return html;
    }
    
    function generateWeeklyPattern() {
        const weekly = recurringRule.weekly || {};
        const days = weekly.days || [];
        let html = '<div class="mb-3"><span class="badge badge-info mb-2">Weekly Pattern</span>';
        
        html += '<p class="mb-1"><strong>On:</strong> ';
        
        if (days.length > 0) {
            days.forEach(function(day) {
                html += '<span class="badge badge-secondary mr-1">' + ucfirst(day) + '</span>';
            });
        } else {
            html += '<span class="text-muted">No days selected</span>';
        }
        
        html += '</p></div>';
        return html;
    }
    
    function generateDailyPattern() {
        return '<div class="mb-3"><span class="badge badge-dark mb-2">Daily Pattern</span><p class="mb-1">Every day</p></div>';
    }
    
    function populateEndCondition() {
        const endCondition = document.getElementById('end-condition');
        const repeatEvery = recurringRule.repeat_every;
        
        let endRule = null;
        switch(repeatEvery) {
            case 'year': endRule = recurringRule.yearly?.end; break;
            case 'month': endRule = recurringRule.monthly?.end; break;
            case 'week': endRule = recurringRule.weekly?.end; break;
            case 'day': endRule = recurringRule.daily?.end; break;
        }
        
        let html = '';
        
        if (endRule) {
            if (endRule.type === 'never') {
                html = '<p class="mb-0"><i class="fa fa-infinity text-success"></i> <strong>Never ends</strong></p>';
            } else if (endRule.type === 'after') {
                const after = endRule.after || 0;
                html = '<p class="mb-0"><i class="fa fa-calendar-times text-warning"></i> <strong>After:</strong> ' + after + ' occurrence(s)</p>';
            } else if (endRule.type === 'on') {
                const date = endRule.on ? formatDate(endRule.on) : 'No date set';
                html = '<p class="mb-0"><i class="fa fa-calendar-check text-info"></i> <strong>On:</strong> ' + date + '</p>';
            }
        } else {
            html = '<p class="mb-0 text-muted">No end condition set</p>';
        }
        
        endCondition.innerHTML = html;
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
    
    populateRecurringDetails();
});
</script>
@endif