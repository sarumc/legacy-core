<?php

declare(strict_types=1);

namespace saru\core\task\async;

use pocketmine\scheduler\AsyncTask;

class WebPageFetchTask extends AsyncTask {
	private string $url;
	private ?string $content = null;
	private string $playerName;

	public function __construct(string $url, string $playerName) {
		$this->url = $url;
		$this->playerName = $playerName;
	}

	public function onRun() : void {
		$content = @file_get_contents($this->url);
		if($content === false) {
			$this->content = null;
		} else {
			$this->content = strip_tags($content);
		}
	}

	public function onCompletion() : void {
		// Cette méthode sera appelée dans le thread principal

		// Envoyer un évènement, ou stocker le résultat dans le plugin pour y accéder
		// Utilisation d'un canal de communication simplifié avec le plugin

		$this->setResult([
			"playerName" => $this->playerName,
			"content" => $this->content,
		]);
	}
}
