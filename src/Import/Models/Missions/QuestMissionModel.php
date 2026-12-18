<?php
	namespace App\Import\Models\Missions;

	use App\Entity\Missions\Mission;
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
			$ctor = match ($this->kind) {
				MissionKind::Optional => QuestMission::optional(...),
				MissionKind::Assignment => QuestMission::assignment(...),
				default => throw MissionConstructionException::incorrectKind(static::class, $this->kind),
			};

			return $ctor($this->id, $this->sort, $this->level, $this->icon, $this->timeLimitMinutes, $this->lives);
		}
	}