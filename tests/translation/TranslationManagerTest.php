<?php

/*
 *      _______  _______  ______    __   __
 *     |       ||   _   ||    _ |  |  | |  |
 *     |  _____||  |_|  ||   | ||  |  | |  |
 *     | |_____ |       ||   |_||_ |  |_|  |
 *     |_____  ||       ||    __  ||       |
 *      _____| ||   _   ||   |  | ||       |
 *     |_______||__| |__||___|  |_||_______|
 *
 * Project made by SaruTeam for PocketMine-MP servers
 * License: GNU Lesser General Public License v3.0 or later
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 */

declare(strict_types=1);

namespace saru\core\tests\translation;

use PHPUnit\Framework\TestCase;
use saru\core\translation\TranslationManager;
use function file_exists;
use function file_put_contents;
use function is_dir;
use function json_encode;
use function mkdir;
use function rmdir;
use function sys_get_temp_dir;
use function uniqid;
use function unlink;
use const JSON_THROW_ON_ERROR;

final class TranslationManagerTest extends TestCase
{
	private string $tmpDir;

	protected function setUp() : void
	{
		TranslationManager::reset();
		$this->tmpDir = sys_get_temp_dir() . '/saru_test_' . uniqid() . '/';
		mkdir($this->tmpDir);
	}

	protected function tearDown() : void
	{
		TranslationManager::reset();
		foreach (['en.json', 'fr.json'] as $f) {
			$path = $this->tmpDir . $f;
			if (file_exists($path)) {
				unlink($path);
			}
		}
		if (is_dir($this->tmpDir)) {
			rmdir($this->tmpDir);
		}
	}

	private function writeLangFile(string $lang, array $data) : void
	{
		file_put_contents(
			$this->tmpDir . $lang . '.json',
			json_encode($data, JSON_THROW_ON_ERROR),
		);
	}

	public function testLoadTranslations() : void
	{
		$this->writeLangFile('en', ['test.key' => 'Hello']);
		$this->writeLangFile('fr', ['test.key' => 'Bonjour']);

		TranslationManager::load($this->tmpDir);

		$this->assertTrue(TranslationManager::hasLanguage('en'));
		$this->assertTrue(TranslationManager::hasLanguage('fr'));
		$this->assertEquals(['en', 'fr'], TranslationManager::availableLanguages());
	}

	public function testTranslateDirectHit() : void
	{
		$this->writeLangFile('en', ['greeting' => 'Hello World']);
		TranslationManager::load($this->tmpDir);

		$this->assertEquals('Hello World', TranslationManager::translate('greeting', 'en'));
	}

	public function testTranslateFallbackToDefaultLang() : void
	{
		$this->writeLangFile('en', ['greeting' => 'Hello']);
		TranslationManager::load($this->tmpDir);

		// 'fr' not loaded — should fall back to en
		$this->assertEquals('Hello', TranslationManager::translate('greeting', 'fr'));
	}

	public function testTranslateFallbackToAnyLang() : void
	{
		$this->writeLangFile('fr', ['greeting' => 'Bonjour']);
		TranslationManager::load($this->tmpDir);

		// 'en' not loaded, 'fr' is — should find it as last resort
		$this->assertEquals('Bonjour', TranslationManager::translate('greeting', 'en'));
	}

	public function testTranslateMissingKeyReturnsBracketedKey() : void
	{
		$this->writeLangFile('en', []);
		TranslationManager::load($this->tmpDir);

		$this->assertEquals('[missing.key]', TranslationManager::translate('missing.key', 'en'));
	}

	public function testTranslateWithParams() : void
	{
		$this->writeLangFile('en', ['welcome' => 'Hello %s!']);
		TranslationManager::load($this->tmpDir);

		$this->assertEquals('Hello Steve!', TranslationManager::translate('welcome', 'en', ['Steve']));
	}

	public function testTranslateWithBarePercentPlaceholders() : void
	{
		$this->writeLangFile('en', ['info' => 'Rank % upgraded to %']);
		TranslationManager::load($this->tmpDir);

		$this->assertEquals(
			'Rank Admin upgraded to Moderator',
			TranslationManager::translate('info', 'en', ['Admin', 'Moderator']),
		);
	}

	public function testDoubleLoadIsIdempotent() : void
	{
		$this->writeLangFile('en', ['key' => 'first']);
		TranslationManager::load($this->tmpDir);

		// Write a different file — should be ignored
		$this->writeLangFile('en', ['key' => 'second']);
		TranslationManager::load($this->tmpDir);

		$this->assertEquals('first', TranslationManager::translate('key', 'en'));
	}

	public function testAvailableLanguagesEmptyWhenNotLoaded() : void
	{
		$this->assertEmpty(TranslationManager::availableLanguages());
	}

	public function testHasLanguageReturnsFalseUnknown() : void
	{
		$this->writeLangFile('en', []);
		TranslationManager::load($this->tmpDir);

		$this->assertFalse(TranslationManager::hasLanguage('xx'));
	}

	public function testLoadHandlesInvalidJson() : void
	{
		file_put_contents($this->tmpDir . 'en.json', '{broken');
		TranslationManager::load($this->tmpDir);

		// Should not crash; invalid JSON → empty messages
		$this->assertTrue(TranslationManager::hasLanguage('en'));
		$this->assertEquals([], TranslationManager::all('en'));
	}
}
