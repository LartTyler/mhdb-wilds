<?php
	namespace App\Import\Filter\Voters;

	use App\Import\Filter\FilterVoterInterface;
	use App\Import\Filter\Vote;
	use App\Import\Importers\Weapons\AbstractWeaponImporter;

	readonly class MatchVoter implements FilterVoterInterface {
		public function __construct(
			protected array $allowList,
		) {}

		public function vote(string $class): Vote {
			if (is_a($class, AbstractWeaponImporter::class, true) && in_array('weapons', $this->allowList)) {
				return Vote::ALLOW;
			}

			$className = VoterUtil::normalizeClassName($class);

			foreach ($this->allowList as $filter) {
				if (str_contains($className, $filter)) {
					return Vote::ALLOW;
				}
			}

			return Vote::DENY;
		}
	}