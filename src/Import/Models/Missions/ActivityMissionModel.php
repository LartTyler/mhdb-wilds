<?php
	namespace App\Import\Models\Missions;

	use App\Entity\Missions\ActivityMission;
	use App\Entity\Missions\ExtraMission;
	use App\Entity\Missions\MainMission;
	use App\Entity\Missions\SideMission;
	use App\Game\MissionKind;

	class ActivityMissionModel extends MissionModel {
		/**
		 * @var ActivityMissionTaskModel[]
		 */
		public array $tasks;

		public function createMission(): ActivityMission {
			$class = match ($this->kind) {
				MissionKind::Main => MainMission::class,
				MissionKind::Side => SideMission::class,
				MissionKind::Extra => ExtraMission::class,
				default => throw MissionConstructionException::incorrectKind(static::class, $this->kind),
			};

			return new $class($this->id, $this->sort);
		}
	}