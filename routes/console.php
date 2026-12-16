<?php

use Illuminate\Support\Facades\Schedule;

// Weekly overdue digest — every Monday at 8:00 AM
Schedule::command('stockpilot:send-overdue-digest')->weeklyOn(1, '08:00');
