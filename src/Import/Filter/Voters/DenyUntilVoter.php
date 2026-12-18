<?php
	namespace App\Import\Filter\Voters;

	use App\Import\Filter\FilterVoterInterface;
	use App\Import\Filter\Vote;

	class DenyUntilVoter implements FilterVoterInterface {
		protected bool $skipping = true;

		public function __construct(
			protected readonly string $skipUntil,
		) {}

		public function vote(string $class): Vote {
			if (!$this->skipping) {
				return Vote::ALLOW;
			}

			if (!str_contains(VoterUtil::normalizeClassName($class), $this->skipUntil)) {
				return Vote::DENY;
			}

			$this->skipping = false;
			return Vote::ALLOW;
		}
	}