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

declare(strict_types = 1);

namespace saru\core\utils;

use function array_slice;
use function array_splice;
use function count;
use function implode;
use function in_array;
use function intval;
use function is_numeric;
use function str_split;
use function substr;
use function var_dump;

/**
 * A utility class for handling and manipulating time-related operations.
 */
final class TimeUtils {

	/**
	 * Converts a string representation of a time interval into a DateTime object by adding or subtracting the provided interval.
	 *
	 * @param string         $format A string representing the time intervals (e.g., '1y2mo3d' for 1 year, 2 months, and 3 days).
	 * @param \DateTime|null $time   An optional DateTime object to use as the base; if null, the current time is used.
	 * @param string         $type   Specifies whether to "add" (default) or "subtract" the intervals from the base time.
	 * @return \DateTime|null Returns the modified DateTime object, or null if the format string is invalid or no changes occur.
	 * @throws \DateMalformedStringException
	 */
	public static function convertStringToDateFormat(string $format, ?\DateTime $time = null, string $type = "add") : ?\DateTime {
		if ($format == "") return null;
		$result = ($time === null ? new \DateTime("now") : $time);
		$parts = str_split($format);
		$timeUnits = ["y" => "year", "mo" => "month", "w" => "week", "d" => "day", "h" => "hour", "m" => "minute", "i" => "minute", "s" => "second"];
		$i = -1;
		$changes = false;

		foreach ($parts as $part) {
			++$i;
			if (!isset($timeUnits[$part])) continue;
			$number = implode("", array_slice($parts, 0, $i));
			if (is_numeric($number)) {
				$result->modify(($type == "add" ? "+" : "-") . intval($number) . $timeUnits[$part]);
				array_splice($parts, 0, $i + 1);
				$i = -1;
				$changes = true;
			}
		}

		if (!$changes) return null;

		return $result;
	}

	/**
	 * Validates whether a given string conforms to a specific time format.
	 *
	 * @param string $timeFormat The string to validate, expected to consist of a numeric value followed by a time unit (e.g., "5d" for 5 days).
	 * @return bool Returns true if the string ends with a valid time unit and starts with a numeric value; otherwise, false.
	 */
	public static function isValidTimeFormat(string $timeFormat) : bool {
		$formats = ["y", "mo", "w", "d", "h", "m", "i", "s"];
		var_dump(substr($timeFormat, -1));
		var_dump(substr($timeFormat, 0, -1));
		var_dump(in_array(substr($timeFormat, -1), $formats, true));
		var_dump(is_numeric(substr($timeFormat, 0, -1)));
		return in_array(substr($timeFormat, -1), $formats, true) && is_numeric(substr($timeFormat, 0, -1));
	}

	/**
	 * Calculates the difference between two DateTime objects and returns it as a formatted string.
	 *
	 * @param \DateTime $target The target DateTime object to compare.
	 * @param \DateTime $object The DateTime object being compared to the target.
	 * @return string A string describing the difference between the two DateTime objects in terms of years, months, days, hours, minutes, and seconds.
	 */
	public static function diffString(\DateTime $target, \DateTime $object) : string {
		$diff = $target->diff($object);
		$result = [];
		if ($diff->y > 0) $result[] = $diff->y . " Year(s)";
		if ($diff->m > 0) $result[] = $diff->m . " Month(s)";
		if ($diff->d > 0) $result[] = $diff->d . " Day(s)";
		if ($diff->h > 0) $result[] = $diff->h . " Hour(s)";
		if ($diff->i > 0) $result[] = $diff->i . " Minute(s)";
		if ($diff->s > 0) $result[] = $diff->s . " Second(s)";

		if (count($result) > 0) {
			return implode(", ", $result);
		} else {
			return $diff->s . " Second(s)";
		}
	}
}
