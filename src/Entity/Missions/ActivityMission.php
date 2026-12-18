<?php
	namespace App\Entity\Missions;

	use App\Game\MissionKind;
	use Doctrine\Common\Collections\ArrayCollection;
	use Doctrine\Common\Collections\Collection;
	use Doctrine\Common\Collections\Selectable;
	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Entity]
	class ActivityMission extends Mission {
		/**
		 * @var Collection<ActivityMissionTask>&Selectable<ActivityMissionTask>
		 */
		#[ORM\OneToMany(mappedBy: 'mission', targetEntity: ActivityMissionTask::class, cascade: ['all'], orphanRemoval: true)]
		private Collection&Selectable $tasks;

		public function __construct(MissionKind $kind, int $gameId, int $sort) {
			parent::__construct($kind, $gameId, $sort);
			$this->tasks = new ArrayCollection();
		}

		/**
		 * @return Selectable<ActivityMissionTask>&Collection<ActivityMissionTask>
		 */
		public function getTasks(): Collection&Selectable {
			return $this->tasks;
		}

		public static function main(int $gameId, int $sort): static {
			return new static(MissionKind::Main, $gameId, $sort);
		}

		public static function side(int $gameId, int $sort): static {
			return new static(MissionKind::Side, $gameId, $sort);
		}

		public static function extra(int $gameId, int $sort): static {
			return new static(MissionKind::Extra, $gameId, $sort);
		}
	}