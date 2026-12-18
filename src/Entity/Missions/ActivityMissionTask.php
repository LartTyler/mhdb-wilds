<?php
	namespace App\Entity\Missions;

	use App\Entity\EntityTrait;
	use DaybreakStudios\Utility\DoctrineEntities\EntityInterface;
	use Doctrine\ORM\Mapping as ORM;
	use Gedmo\Mapping\Annotation\Translatable;

	#[ORM\Entity(readOnly: true)]
	#[ORM\Table(name: 'mission_tasks')]
	class ActivityMissionTask implements EntityInterface {
		use EntityTrait;

		#[ORM\ManyToOne(targetEntity: ActivityMission::class, inversedBy: 'tasks')]
		#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
		private ActivityMission $mission;

		#[Translatable]
		#[ORM\Column(nullable: true)]
		private ?string $label = null;

		public function __construct(ActivityMission $mission) {
			$this->mission = $mission;
		}

		public function getLabel(): ?string {
			return $this->label;
		}
	}