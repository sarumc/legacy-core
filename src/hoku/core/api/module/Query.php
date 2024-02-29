<?php

declare(strict_types=1);

//a stolen code cause i was too lazy

namespace hoku\core\api\module;

use Exception;

final class Query {

    /**
     * @param string $host Ip/dns address being queried
     * @param int $port Port on the ip being queried
     * @param int $timeout Seconds before socket times out
     *
     * @return string[]|int[]
     * @throws Exception
     */
    public static function query(string $host, int $port, int $timeout = 4) {
        $socket = @fsockopen('udp://'.$host, $port, $errno, $errstr, $timeout);

        if($errno) {
            fclose($socket);
            throw new Exception($errstr, $errno);
        } else if(!$socket) {
            throw new Exception($errstr/*, $errno*/); //something wrong here
        }

        stream_Set_Timeout($socket, $timeout);
        stream_Set_Blocking($socket, true);

        // hardcoded magic https://github.com/facebookarchive/RakNet/blob/1a169895a900c9fc4841c556e16514182b75faf8/Source/RakPeer.cpp#L135
        $OFFLINE_MESSAGE_DATA_ID = \pack('c*', 0x00, 0xFF, 0xFF, 0x00, 0xFE, 0xFE, 0xFE, 0xFE, 0xFD, 0xFD, 0xFD, 0xFD, 0x12, 0x34, 0x56, 0x78);
        $command = \pack('cQ', 0x01, time()); // DefaultMessageIDTypes::ID_UNCONNECTED_PING + 64bit current time
        $command .= $OFFLINE_MESSAGE_DATA_ID;
        $command .= \pack('Q', 2); // 64bit guid
        $length = \strlen($command);

        if($length !== fwrite($socket, $command, $length)) {
            throw new Exception("Failed to write on socket.", E_WARNING);
        }

        $data = fread($socket, 4096);

        fclose($socket);

        if(empty($data) or $data === false) {
            throw new Exception("Server failed to respond", E_WARNING);
        }
        if(!str_starts_with($data, "\x1C")) {
            throw new Exception("First byte is not ID_UNCONNECTED_PONG.", E_WARNING);
        }
        if(substr($data, 17, 16) !== $OFFLINE_MESSAGE_DATA_ID) {
            throw new Exception("Magic bytes do not match.");
        }

        $data = \substr($data, 35);
        $data = \explode(';', $data);

        return [
            'GameName' => $data[0],
            'HostName' => $data[1],
            'Protocol' => $data[2],
            'Version' => $data[3],
            'Players' => $data[4],
            'MaxPlayers' => $data[5],
            'Unknown2' => $data[6],
            'Map' => $data[7],
            'GameMode' => $data[8],
            'Unknown3' => $data[9],
        ];
    }
}