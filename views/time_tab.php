<div id="time-tab"></div>

<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/time/time" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<div id="report_btn" style="font-size: large; float: right;">
    <a href="/show/report/time/time" title="Report">
        <i class="btn btn-default tab-btn fa fa-bar-chart-o"></i>
    </a>
</div>
<h2><i class="fa fa-clock-o"></i> <span data-i18n="time.title"></span></h2>

<div id="time-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
<div id="time-table"></div>

<script>
$(document).on('appReady', function(){
    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    $.getJSON(appUrl + '/module/time/get_data/' + serialNumber, function(data){

        // Check if we have Time data
        if (data.length == 0){
            $('#time-msg').text(i18n.t('no_data'));
        } else {
            // Hide loading message
            $('#time-msg').text('');

            var rows = ''

            for (var prop in data){

                // Format Yes booleans
                if((prop == 'autotimezone' || prop == 'networktime_status' || prop == 'location_enabled' || prop == 'automatic_time_only_enabled' || prop == 'automatic_time_zone_enabled') && data[prop] == 1){
                   rows = rows + '<tr><th>'+escapeHtml(i18n.t('time.'+prop))+'</th><td><span class="label label-success">'+escapeHtml(i18n.t('yes'))+'</span></td></tr>';
                // Format No booleans
                } else if((prop == 'autotimezone' || prop == 'networktime_status' || prop == 'location_enabled' || prop == 'automatic_time_only_enabled' || prop == 'automatic_time_zone_enabled') && data[prop] == 0){
                   rows = rows + '<tr><th>'+escapeHtml(i18n.t('time.'+prop))+'</th><td><span class="label label-danger">'+escapeHtml(i18n.t('no'))+'</span></td></tr>';
                // Skip unset timed prefs (NULL until a client reports them)
                } else if((prop == 'automatic_time_only_enabled' || prop == 'automatic_time_zone_enabled') && (data[prop] === null || data[prop] === '')){
                   continue;
                } else {
                    rows = rows + '<tr><th>'+escapeHtml(i18n.t('time.'+prop))+'</th><td>'+escapeHtml(data[prop])+'</td></tr>';
                }
            }

            $('#time-table').html(
                '<div style="max-width:450px;">' +
                    '<table class="table table-striped table-condensed"><tbody>' + rows + '</tbody></table>' +
                '</div>'
            );
        }
    });
});
</script>
