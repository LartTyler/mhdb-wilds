<?php
	namespace App\Import\Filter;

	interface FilterVoterInterface {
		public function vote(string $class): Vote;
	}