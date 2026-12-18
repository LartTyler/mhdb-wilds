<?php
	namespace App\Entity\Missions;

	use App\Game\MissionIconKind;
	use App\Game\MissionKind;
	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Entity]
	class AssignmentMission extends QuestMission {
		public function __construct(
			int $gameId,
			int $sort,
			int $level,
			MissionIconKind $icon,
			int $timeLimitMinutes,
			int $lives,
		) {
			parent::__construct(MissionKind::Assignment, $gameId, $sort, $level, $icon, $timeLimitMinutes, $lives);
		}

		public function getKind(): MissionKind {
			return MissionKind::Assignment;
		}
	}