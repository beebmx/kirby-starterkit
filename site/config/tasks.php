<?php

use Beebmx\KirbyScheduler\Facades\Schedule;

Schedule::call(function () {
    //
})->monthly()->name('Example');
