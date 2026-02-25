<?php

namespace Laravel\Octane\Swoole;

use Laravel\Octane\Worker;

class WorkerState
{
    public $server;

    public $workerId;

    public $workerPid;

    public Worker $worker;

    public $client;

    public $timerTable;

    public $cacheTable;

    public $tables = [];

    public $tickTimerId;

    public $lastRequestTime;
}
