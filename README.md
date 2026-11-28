# Time

This module reports on a few basic facts about time.

## Table Schema

The table contains the following information, one row per machine:

* id (int) Unique id
* serial_number (string) Serial Number
* timezone (string) Country/City
* networktime_status (boolean) Is network time on
* networktime_server (string) List of network time servers enabled
* autotimezone (boolean) Is auto time zone on (`com.apple.timezone.auto` → `Active`)
* cur_local_time (string) Current local time when the script ran
* location_enabled (boolean) Location Services enabled
* automatic_time_only_enabled (boolean) `TMAutomaticTimeOnlyEnabled` from timed prefs
* automatic_time_zone_enabled (boolean) `TMAutomaticTimeZoneEnabled` from timed prefs
