<?php
	namespace App\Import\Models\Missions;

	use App\Entity\Missions\ActivityMission;
	use App\Game\MissionKind;

	class ActivityMissionModel extends MissionModel {
		/**
		 * @var ActivityMissionTaskModel[]
		 */
		public array $tasks;

		public function createMission(): ActivityMission {
			$ctor = match ($this->kind) {
				MissionKind::Main => ActivityMission::main(...),
				MissionKind::Side => ActivityMission::side(...),
				MissionKind::Extra => ActivityMission::extra(...),
				default => throw MissionConstructionException::incorrectKind(static::class, $this->kind),
			};

			return $ctor($this->id, $this->sort);
		}
	}