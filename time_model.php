<?php

use munkireport\models\MRModel as Eloquent;

class Time_model extends Eloquent
{
    protected $table = 'time';

    protected $hidden = ['id', 'serial_number'];

    protected $fillable = [
      'serial_number',
      'timezone',
      'networktime_status',
      'networktime_server',
      'autotimezone',
      'cur_local_time',
      'location_enabled',
      'automatic_time_only_enabled',
      'automatic_time_zone_enabled',
    ];
}

