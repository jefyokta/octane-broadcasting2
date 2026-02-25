<?php

namespace Laravel\Octane\Swoole\Handlers;

use Laravel\Octane\Swoole\WorkerState;

class OnWebsocketOpen
{

    public function __construct(protected WorkerState $workerState) {}

    function __invoke($server, $request)
    {

        $server->push($request->fd, json_encode([
            "event" => "pusher:connection_established",
            "data" => [
                "socket_id" => $request->fd . "." . random_int(1, 1000),
                "activity_timeout" => 30
            ]
        ]));
    }
}
