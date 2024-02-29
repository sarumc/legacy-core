<?php

declare(strict_types=1);

namespace hoku\core\api\discord\tasks;

use hoku\core\api\discord\types\Embed;
use hoku\core\api\discord\types\Message;
use pocketmine\scheduler\AsyncTask;
use pocketmine\Server;

class SendWebHookTask extends AsyncTask {

    private string $webhook;
    private Message|Embed $json;

    public function __construct(string $webhook, Message|Embed $json) {
        $this->webhook = $webhook;
        $this->json = $json;
    }

    public function onRun() : void {
        $curl = curl_init($this->webhook);

        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($this->json));
        curl_setopt($curl, CURLOPT_POST, true);

        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $this->setResult([curl_exec($curl), curl_getinfo($curl, CURLINFO_RESPONSE_CODE)]);
        curl_close($curl);
    }

    public function onCompletion() : void {
        $res = $this->getResult();
        if(!in_array($res[1], [200, 204])) {
            Server::getInstance()->getLogger()->error("Got an error ({$res[1]}): {$res[0]}");
        }
    }
}