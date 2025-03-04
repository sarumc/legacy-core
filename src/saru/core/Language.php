<?php

declare(strict_types=1);

namespace saru\core;

use pocketmine\lang\Translatable;
use saru\core\player\CustomPlayer;

class Language {

	private array $translations = [];
	private string $lang;

	public function __construct(string $lang) {
		$this->lang = $lang;
		$this->loadTranslations();
	}

	public function loadTranslations(): void {
		$filePath = __DIR__ . "/../../../resources/lang/{$this->lang}.json";

		if (file_exists($filePath)) {
			$this->translations = json_decode(file_get_contents($filePath), true);
		} else {
			// Fallback to French if the specified language file does not exist
			$this->translations = json_decode(file_get_contents(__DIR__ . "/../../../resources/lang/fr.json"), true);
		}
	}

	public function translate(Translatable|string $message, array $params = []): string {
		if ($message instanceof Translatable) {
			$message = $message->getText();
		}

		$translatedMessage = $this->translations[$message] ?? $message;
		if (is_array($params)) {
			foreach ($params as $key => $value) {
				$translatedMessage = preg_replace("/%/", $value, $translatedMessage, 1);
			}
		}

		return $translatedMessage ?? "";
	}

	public function getLang(): string {
		return $this->lang;
	}

	public static function get(string $lang): self {
		return new self($lang);
	}
}