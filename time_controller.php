<?php 

/**
 * time class
 *
 * @package munkireport
 * @author 
 **/
class Time_controller extends Module_controller
{
	    function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }
	
    /**
     * Get time information for serial_number
     *
     * @param string $serial serial number
     **/
    public function get_data($serial_number = '')
    {
        jsonView(
            Time_model::select('time.*')
            ->whereSerialNumber($serial_number)
            ->filter()
            ->limit(1)
            ->first()
            ->toArray()
        );
    }

    public function get_list($column = '')
    {
        // Sanitize input
        $column = preg_replace("/[^A-Za-z0-9_\-]+/", '', $column);
        
        // Whitelist allowed columns to prevent column injection
        $allowed_columns = [
            'timezone', 'networktime_status', 'networktime_server', 'autotimezone',
            'cur_local_time', 'location_enabled',
            'automatic_time_only_enabled', 'automatic_time_zone_enabled',
        ];
        
        if (!in_array($column, $allowed_columns)) {
            jsonView([]);
            return;
        }
        
        jsonView(
            Time_model::selectRaw("$column AS label, count(*) AS count")
                ->filter()
                ->groupBy($column)
                ->orderBy('count', 'desc')
                ->get()
                ->toArray()
        );
    }
} 