<?php

namespace Laravel\Octane\Swoole\Handlers;

use Illuminate\Support\Facades\Broadcast;

class OnWebsocketMessage
{

    public function __construct(protected $server) {}

    function __invoke( $frame)
    {

        // $this->workerState->worker->app(Broadcast::class);
        $data = json_decode($frame->data, true);

        if (!$data['event']) {
            return;
        }

        if ($data['event'] === 'pusher:subscribe') {
            $this->handleSubscribeMessage( $data['data'], $frame->fd);
        }

        if ($data['event'] === 'pusher:ping') {
            $this->server->push($frame->fd,json_encode(["event"=>"pusher:pong","data"=>[]]));
        }
    }

    protected function handleSubscribeMessage( $data, $fd)
    {

        $channel = $data['channel'];
        $auth = $data['auth'];
        $this->server->push($fd, json_encode(["event" => "pusher_internal:subscription_succeeded", "channel" => $channel, "data" => []]));
    }
}
