<?php
	namespace App\Entity\Missions;

	use App\Entity\Monster;
	use App\Game\ObjectiveTargetKind;
	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Entity(readOnly: true)]
	class MonsterObjectiveTarget extends ObjectiveTarget {
		#[ORM\ManyToOne(targetEntity: Monster::class)]
		#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
		private Monster $monster;

		#[ORM\Column(options: ['unsigned' => true])]
		private int $count;

		public function __construct(MissionObjective $objective, Monster $monster, int $count) {
			parent::__construct($objective, ObjectiveTargetKind::Monster);

			$this->monster = $monster;
			$this->count = $count;
		}

		public function getMonster(): Monster {
			return $this->monster;
		}

		public function getCount(): int {
			return $this->count;
		}
	}