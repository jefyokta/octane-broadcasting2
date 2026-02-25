<?php

namespace Laravel\Octane\Swoole\Handlers;

use Illuminate\Support\Facades\Auth;
use Laravel\Octane\Swoole\WorkerState;
use Swoole\Http\Server;
use Swoole\WebSocket\Server as WebSocketServer;

class OnWebsocketHandshake
{


    public function __construct(
        protected WebSocketServer $server,
        protected WorkerState $workerState
    ) {}

    function __invoke($request, $response)
    {

        return $this->upgrade($request, $response);
    }

    protected function upgrade($request, $response)
    {
        // dd($request);
        $secWebSocketKey = $request->header['sec-websocket-key'];
        $pattern = '#^[+/0-9A-Za-z]{21}[AQgw]==$#';
        if (0 === preg_match($pattern, $secWebSocketKey) || 16 !== strlen(base64_decode($secWebSocketKey))) {
            $response->end();
            return false;
        }
        $key = base64_encode(
            sha1(
                $request->header['sec-websocket-key'] . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11',
                true
            )
        );

        $headers = [
            'Upgrade' => 'websocket',
            'Connection' => 'Upgrade',
            'Sec-WebSocket-Accept' => $key,
            'Sec-WebSocket-Version' => '13',
        ];

        if (isset($request->header['sec-websocket-protocol'])) {
            $headers['Sec-WebSocket-Protocol'] = $request->header['sec-websocket-protocol'];
        }
        foreach ($headers as $key => $val) {
            $response->header($key, $val);
        }

        $response->status(101);;



        $this->defer(function () use ($request) {
            (new OnWebsocketOpen( $this->workerState))($this->server, $request);
        });
        return true;
    }

    protected  function serverCanDefer($server)
    {
        return method_exists($server, 'defer');
    }

    protected function defer($callback)
    {
        // swoole version issue
        //v4.xx
        if ($this->serverCanDefer($this->server)) {
            $this->server->defer($callback);
        } else {
            // v6.xx
            \Swoole\Event::defer($callback);
        }
    }
}
