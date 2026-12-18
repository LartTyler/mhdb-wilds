<?php
	namespace App\Entity\Missions;

	use App\Entity\EntityTrait;
	use App\Game\ObjectiveTargetKind;
	use DaybreakStudios\Utility\DoctrineEntities\EntityInterface;
	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Entity(readOnly: true)]
	#[ORM\Table(name: 'objective_targets')]
	#[ORM\InheritanceType('SINGLE_TABLE')]
	#[ORM\DiscriminatorColumn(name: 'kind', enumType: ObjectiveTargetKind::class)]
	#[ORM\DiscriminatorMap([
		ObjectiveTargetKind::Monster->value => MonsterObjectiveTarget::class,
	])]
	abstract class ObjectiveTarget implements EntityInterface {
		use EntityTrait;

		#[ORM\OneToOne(inversedBy: 'target', targetEntity: MissionObjective::class)]
		#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
		protected MissionObjective $objective;

		protected ObjectiveTargetKind $kind;

		protected function __construct(MissionObjective $objective, ObjectiveTargetKind $kind) {
			$this->objective = $objective;
			$this->kind = $kind;
		}

		public function getKind(): ObjectiveTargetKind {
			return $this->kind;
		}

		public function getObjective(): MissionObjective {
			return $this->objective;
		}
	}