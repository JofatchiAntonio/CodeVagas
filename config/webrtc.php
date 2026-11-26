<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Servidores ICE (STUN / TURN)
    |--------------------------------------------------------------------------
    |
    | O STUN descobre o endereço público de cada par. O TURN é necessário em
    | redes com NAT restritivo: o media é então relayado pelo servidor.
    |
    */

    'stun' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('WEBRTC_STUN_SERVERS', 'stun:stun.l.google.com:19302')),
    ))),

    'turn' => [
        'urls' => env('WEBRTC_TURN_URL'),
        'username' => env('WEBRTC_TURN_USERNAME'),
        'credential' => env('WEBRTC_TURN_CREDENTIAL'),
    ],

];
