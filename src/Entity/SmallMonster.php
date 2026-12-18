<?php
	namespace App\Entity;

	use App\Game\MonsterKind;
	use App\Game\Species;
	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Entity]
	class SmallMonster extends Monster {
		public function __construct(int $gameId, Species $species, string $name) {
			parent::__construct($gameId, MonsterKind::Small, $species, $name);
		}
	}