<?php
	namespace App\Entity\Missions;

	use App\Game\MissionKind;
	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Entity]
	class MainMission extends ActivityMission {
		public function __construct(int $gameId, int $sort) {
			parent::__construct(MissionKind::Main, $gameId, $sort);
		}

		public function getKind(): MissionKind {
			return MissionKind::Main;
		}
	}