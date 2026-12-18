<?php
	namespace App\Import\Filter;

	interface DecisionStrategyInterface {
		public function decide(iterable $results): bool;
	}