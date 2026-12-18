<?php
	namespace App\Import\Filter\Strategies;

	use App\Import\Filter\DecisionStrategyInterface;
	use App\Import\Filter\Vote;

	readonly class ConsensusStrategy implements DecisionStrategyInterface {
		public function __construct(
			protected bool $allowIfAllAbstain = true,
		) {}

		public function decide(iterable $results): bool {
			$allow = 0;
			$deny = 0;

			foreach ($results as $result) {
				match ($result) {
					Vote::ALLOW => ++$allow,
					Vote::DENY => ++$deny,
				};
			}

			if ($allow > $deny) {
				return true;
			} else if ($deny > 0) {
				return false;
			}

			return $this->allowIfAllAbstain;
		}
	}