<?php
	namespace App\Import\Filter;

	class Filters {
		public function __construct(
			protected readonly DecisionStrategyInterface $strategy,
			protected array $voters = [],
		) {}

		public function addVoter(FilterVoterInterface $voter): static {
			$this->voters[] = $voter;
			return $this;
		}

		public function allow(string $class): bool {
			$results = array_map(fn(FilterVoterInterface $voter) => $voter->vote($class), $this->voters);
			return  $this->strategy->decide($results);
		}
	}