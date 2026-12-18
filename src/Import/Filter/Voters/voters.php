<?php
	namespace App\Import\Filter\Voters;

	function normalizeClassName(string $class): string {
		return strtolower(substr($class, strrpos($class, '\\') + 1));
	}
