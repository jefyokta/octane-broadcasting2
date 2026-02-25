<?php

namespace Laravel\Octane\Swoole\Broadcasters;

use Error;
use Illuminate\Broadcasting\Broadcasters\Broadcaster;
use Illuminate\Broadcasting\Broadcasters\UsePusherChannelConventions;
use Swoole\Http\Server as HttpServer;
use Swoole\WebSocket\Server;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class SwooleBroadcaster  extends Broadcaster
{

    use UsePusherChannelConventions;
    /**
     *
     * @var Server
     */
    protected  $server = null;

    public function __construct()
    {
        // dont wanna change the key of swoole server in laravel service provider, so it still httpserver
        if (! $this->server && app()->bound(HttpServer::class)) {
          
            $this->server = app(HttpServer::class);
        }
        // if (!($this->server instanceof Server)) {
        //     throw new Error("Cannot use swoole driver without octane swoole websocket");
        // }
    }

    function auth($request)
    {

        $channelName = $this->normalizeChannelName($request->channel_name);

        if (empty($request->channel_name) || ($this->isGuardedChannel($request->channel_name) &&
            ! $this->retrieveUser($request, $channelName))) {
            throw new AccessDeniedHttpException;
        }
        return   parent::verifyUserCanAccessChannel($request, $request->channel_name);
    }


    function broadcast(array $channels, $event, array $payload = [])
    {

        // If there is no underlying Swoole server bound, do nothing.
        if (! $this->server) {
            return;
        }

        $channels = collect($channels)
            ->map(fn($ch) => $this->normalizeChannelName($ch))
            ->values()
            ->all();

        foreach ($this->server->connections as $fd) {
            if ($this->isWebsocketConncetion($fd)) {
                $this->server->push($fd, json_encode([
                    "event" => $event,
                    "data" => [...$payload, "socket" => "octane"]
                ]));
            }
        }
    }

    function validAuthenticationResponse($request, $result) {}

    protected function isWebsocketConncetion($fd)
    {

        return 0 !== $this->server->getClientInfo($fd)['websocket_status'];
    }
}
