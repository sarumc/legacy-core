<?php

declare(strict_types=1);

namespace saru\core\network\packet;

class ProtocolInfo
{
    public const int PROTOCOL_VERSION = 1;

    // Authentication Packets
    public const int AUTH_REQUEST_PACKET = 0x00;
    public const int AUTH_RESPONSE_PACKET = 0x01;

    // Network Packets
    public const int REGISTER_SERVER_PACKET = 0x02;
    public const int SERVER_LIST_REQUEST_PACKET = 0x07;
    public const int SERVER_LIST_RESPONSE_PACKET = 0x08;

    // Transfer Packets
    public const int TRANSFER_REQUEST_PACKET = 0x03;
    public const int TRANSFER_RESPONSE_PACKET = 0x04;

    // Player Information Packets
    public const int PLAYER_INFO_REQUEST_PACKET = 0x05;
    public const int PLAYER_INFO_RESPONSE_PACKET = 0x06;
    public const int FIND_PLAYER_REQUEST_PACKET = 0x09;
    public const int FIND_PLAYER_RESPONSE_PACKET = 0x0a;
    public const int UPDATE_PLAYER_LATENCY_PACKET = 0x0b;
}
