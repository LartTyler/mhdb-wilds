<?php
	namespace App\Entity\Missions;

	use App\Entity\EntityTrait;
	use App\Entity\Location;
	use App\Game\ObjectiveKind;
	use DaybreakStudios\Utility\DoctrineEntities\EntityInterface;
	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Entity]
	#[ORM\Table(name: 'mission_objectives')]
	class MissionObjective implements EntityInterface {
		use EntityTrait;

		#[ORM\OneToOne(inversedBy: 'objective', targetEntity: Mission::class)]
		#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
		private Mission $mission;

		#[ORM\Column]
		private ObjectiveKind $kind;

		#[ORM\Embedded]
		private ObjectiveRequirements $requirements;

		#[ORM\OneToOne(mappedBy: 'objective', targetEntity: ObjectiveTarget::class, cascade: ['all'], orphanRemoval: true)]
		private ObjectiveTarget $target;

		#[ORM\ManyToOne(targetEntity: Location::class)]
		#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
		private Location $location;

		public function __construct(
			Mission $mission,
			ObjectiveKind $kind,
			ObjectiveRequirements $requirements,
			Location $location,
		) {
			$this->mission = $mission;
			$this->kind = $kind;
			$this->requirements = $requirements;
			$this->location = $location;
		}

		public function getKind(): ObjectiveKind {
			return $this->kind;
		}

		public function getRequirements(): ObjectiveRequirements {
			return $this->requirements;
		}

		public function setRequirements(ObjectiveRequirements $requirements): static {
			$this->requirements = $requirements;
			return $this;
		}

		public function getLocation(): Location {
			return $this->location;
		}

		public function setLocation(Location $location): static {
			$this->location = $location;
			return $this;
		}

		public function getTarget(): ObjectiveTarget {
			return $this->target;
		}

		public function setTarget(ObjectiveTarget $target): static {
			$this->target = $target;
			return $this;
		}
	}