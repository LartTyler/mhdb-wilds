<?php
	namespace App\Entity\Missions;

	use App\Game\MissionKind;
	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Entity]
	class ExtraMission extends ActivityMission {
		public function __construct(int $gameId, int $sort) {
			parent::__construct(MissionKind::Extra, $gameId, $sort);
		}

		public function getKind(): MissionKind {
			return MissionKind::Extra;
		}
	}