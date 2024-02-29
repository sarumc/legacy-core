<?php

declare(strict_types=1);

namespace hoku\core\api\discord\types;

class Message implements \JsonSerializable {

    protected array $data = [];

    public function setContent(string $content): void{
        $this->data["content"] = $content;
    }

    public function setUsername(string $username): void{
        $this->data["username"] = $username;
    }

    public function setAvatarURL(string $avatarURL): void{
        $this->data["avatar_url"] = $avatarURL;
    }

    public function addEmbed(Embed $embed):void{
        if(!empty(($arr = $embed->toArray()))){
            $this->data["embeds"][] = $arr;
        }
    }

    public function jsonSerialize(){
        return $this->data;
    }
}