<?php
	namespace App\Import\Models\Missions;

	use App\Entity\Missions\AssignmentMission;
	use App\Entity\Missions\Mission;
	use App\Entity\Missions\OptionalMission;
	use App\Entity\Missions\QuestMission;
	use App\Game\MissionIconKind;
	use App\Game\MissionKind;
	use Symfony\Component\Serializer\Attribute\SerializedName;

	class QuestMissionModel extends MissionModel {
		public int $level;

		/**
		 * @var array<Locale::*, string>
		 */
		#[SerializedName('client_names')]
		public array $clientNames;

		public MissionIconKind $icon;

		#[SerializedName('time_limit_minutes')]
		public int $timeLimitMinutes;

		public int $lives;

		public function createMission(): Mission {
			$class = match ($this->kind) {
				MissionKind::Optional => OptionalMission::class,
				MissionKind::Assignment => AssignmentMission::class,
				default => throw MissionConstructionException::incorrectKind(static::class, $this->kind),
			};

			return new $class($this->id, $this->sort, $this->level, $this->icon, $this->timeLimitMinutes, $this->lives);
		}
	}