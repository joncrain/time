// Time module formatters

// Format binary Yes/No values with success/danger classes
// 1 = Yes (success), 0 = No (danger), null/empty = Unknown (warning)
var formatTimeYesNo = function(col, row) {
    var cell = $('td:eq('+col+')', row),
        value = cell.text().trim();
    
    switch (value) {
        case '1':
            value = mr.label(i18n.t('yes'), 'success');
            break;
        case '0':
            value = mr.label(i18n.t('no'), 'danger');
            break;
        default:
            value = mr.label(i18n.t('unknown'), 'warning');
    }
    
    cell.html(value);
}

// Format location enabled with inverted logic (enabled = success, disabled = danger)
var formatTimeLocationEnabled = function(col, row) {
    var cell = $('td:eq('+col+')', row),
        value = cell.text().trim();
    
    switch (value) {
        case '1':
            value = mr.label(i18n.t('yes'), 'success');
            break;
        case '0':
            value = mr.label(i18n.t('no'), 'danger');
            break;
        default:
            value = mr.label(i18n.t('unknown'), 'warning');
    }
    
    cell.html(value);
}

// Format network time status with inverted logic (enabled = success, disabled = danger)
var formatTimeNetworkTimeStatus = function(col, row) {
    var cell = $('td:eq('+col+')', row),
        value = cell.text().trim();
    
    switch (value) {
        case '1':
            value = mr.label(i18n.t('yes'), 'success');
            break;
        case '0':
            value = mr.label(i18n.t('no'), 'danger');
            break;
        default:
            value = mr.label(i18n.t('unknown'), 'warning');
    }
    
    cell.html(value);
}

// Format auto timezone with inverted logic (enabled = success, disabled = danger)
var formatTimeAutoTimezone = function(col, row) {
    var cell = $('td:eq('+col+')', row),
        value = cell.text().trim();
    
    switch (value) {
        case '1':
            value = mr.label(i18n.t('yes'), 'success');
            break;
        case '0':
            value = mr.label(i18n.t('no'), 'danger');
            break;
        default:
            value = mr.label(i18n.t('unknown'), 'warning');
    }
    
    cell.html(value);
}

var timeNetworktimeStatusFilter = function(col, d) {
    if (d.search.value == 'time_networktime_status_on') {
        d.columns[col].search.value = '= 1';
        d.search.value = '';
    } else if (d.search.value == 'time_networktime_status_off') {
        d.columns[col].search.value = '= 0';
        d.search.value = '';
    }
}

var timeAutotimezoneFilter = function(col, d) {
    if (d.search.value == 'time_autotimezone_on') {
        d.columns[col].search.value = '= 1';
        d.search.value = '';
    } else if (d.search.value == 'time_autotimezone_off') {
        d.columns[col].search.value = '= 0';
        d.search.value = '';
    }
}

var timeLocationEnabledFilter = function(col, d) {
    if (d.search.value == 'time_location_enabled_on') {
        d.columns[col].search.value = '= 1';
        d.search.value = '';
    } else if (d.search.value == 'time_location_enabled_off') {
        d.columns[col].search.value = '= 0';
        d.search.value = '';
    }
}

var timeAutomaticTimeOnlyFilter = function(col, d) {
    if (d.search.value == 'time_automatic_time_only_enabled_on') {
        d.columns[col].search.value = '= 1';
        d.search.value = '';
    } else if (d.search.value == 'time_automatic_time_only_enabled_off') {
        d.columns[col].search.value = '= 0';
        d.search.value = '';
    }
}

var timeAutomaticTimeZoneFilter = function(col, d) {
    if (d.search.value == 'time_automatic_time_zone_enabled_on') {
        d.columns[col].search.value = '= 1';
        d.search.value = '';
    } else if (d.search.value == 'time_automatic_time_zone_enabled_off') {
        d.columns[col].search.value = '= 0';
        d.search.value = '';
    }
}
