<?php

namespace App\Http\Controllers\Testing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Jobs\Testing\TestJob;
use Carbon\Carbon;

class TestingController extends Controller
{
    //

    public function scheduleCron(){
        $emails = array('kunalmahajan710@gmail.com');
        TestJob::dispatch($emails)->delay(Carbon::now()->addSeconds(2))->onQueue(env('APP_URL'));
        echo "CRON JOB SCHEDULED";
    }
}
