<?php
	namespace App\Import\Filter\Voters;

	readonly class VoterUtil {
		private function __construct() {}

		public static function normalizeClassName(string $class): string {
			return strtolower(substr($class, strrpos($class, '\\') + 1));
		}
	}