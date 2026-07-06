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

if ($argc < 3) {
	fwrite(STDERR, "Usage: php make-phar.php <phar_name> <git_hash>\n");
	exit(1);
}

$pharName = $argv[1];
$gitHash = $argv[2];

define('PHAR_FILE', __DIR__ . '/../' . $pharName . '.phar');
const PLUGIN_FILE = __DIR__ . '/../plugin.yml';
const SRC_DIR = __DIR__ . '/../src';
const RESOURCES_DIR = __DIR__ . '/../resources';
const ENV_FILE = __DIR__ . '/../.env';
const COMPOSER_FILE = __DIR__ . '/../composer.json';

/**
 * Creates a PHAR file and adds files from the source and resource directories.
 *
 * @param string $gitHash The git hash to include in the PHAR metadata.
 */
function createPhar(string $gitHash, string $pharName) : void {
	if (file_exists(PHAR_FILE)) {
		unlink(PHAR_FILE); // Remove existing PHAR file
	}

	try {
		$phar = new Phar(PHAR_FILE);
		$phar->startBuffering();

		$phar->setStub($phar->createDefaultStub('src/saru/' . strtolower($pharName) . '/' . ucfirst($pharName) . '.php'));

		addFilesToPhar($phar, SRC_DIR, "src/");
		addFilesToPhar($phar, RESOURCES_DIR, 'resources/');

		addFileToPhar($phar, PLUGIN_FILE, "plugin.yml");
		addFileToPhar($phar, ENV_FILE, '.env');
		addFileToPhar($phar, COMPOSER_FILE, "composer.json");

		$phar->setMetadata([
			'git_hash' => $gitHash,
			'build_date' => date('Y-m-d H:i:s'),
		]);

		$phar->stopBuffering();

		echo "Successfully created " . PHAR_FILE . "\n";

	} catch (Exception $e) {
		fwrite(STDERR, "Failed to create " . PHAR_FILE . ": " . $e->getMessage() . "\n");
		exit(1);
	}
}

/**
 * Adds all files from a directory to a PHAR file.
 *
 * @param Phar   $phar      The PHAR object.
 * @param string $directory The directory to add files from.
 * @param string $prefix    Optional prefix for the file paths in the PHAR.
 */
function addFilesToPhar(Phar $phar, string $directory, string $prefix = '') : void {
	if (!is_dir($directory)) {
		return; // Skip if the directory does not exist
	}

	$directoryIterator = new RecursiveDirectoryIterator($directory);
	$iterator = new RecursiveIteratorIterator($directoryIterator);

	foreach ($iterator as $file) {
		if ($file->isFile()) {
			$relativePath = $prefix . str_replace($directory . '/', '', $file->getPathname());
			$phar->addFile($file->getPathname(), $relativePath);
		}
	}
}

/**
 * Adds a single file to the PHAR if it exists.
 *
 * @param Phar   $phar     The PHAR object.
 * @param string $filePath The path to the file.
 * @param string $pharPath The path in the PHAR.
 */
function addFileToPhar(Phar $phar, string $filePath, string $pharPath) : void {
	if (file_exists($filePath)) {
		$phar->addFile($filePath, $pharPath);
	}
}

createPhar($gitHash, $pharName);
