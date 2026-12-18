<?php
	namespace App\Entity\Missions;

	use App\Entity\EntityTrait;
	use App\Entity\Item;
	use DaybreakStudios\Utility\DoctrineEntities\EntityInterface;
	use Doctrine\Common\Collections\ArrayCollection;
	use Doctrine\Common\Collections\Collection;
	use Doctrine\Common\Collections\Selectable;
	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Entity]
	#[ORM\Table(name: 'mission_rewards')]
	class MissionRewards implements EntityInterface {
		use EntityTrait;

		#[ORM\OneToOne(inversedBy: 'rewards', targetEntity: Mission::class)]
		#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
		private Mission $mission;

		#[ORM\Column(options: ['unsigned' => true])]
		private int $zenny;

		#[ORM\Column(options: ['unsigned' => true])]
		private int $hunterRankPoints;

		#[ORM\Column(options: ['unsigned' => true])]
		private int $guildPoints;

		/**
		 * @var Selectable<MissionItemReward>&Collection<MissionItemReward>
		 */
		#[ORM\OneToMany(mappedBy: 'rewards', targetEntity: MissionItemReward::class, cascade: ['all'])]
		private Collection&Selectable $items;

		public function __construct(Mission $mission, int $zenny, int $hunterRankPoints, int $guildPoints) {
			$this->mission = $mission;
			$this->zenny = $zenny;
			$this->hunterRankPoints = $hunterRankPoints;
			$this->guildPoints = $guildPoints;

			$this->items = new ArrayCollection();
		}

		public function getMission(): Mission {
			return $this->mission;
		}

		public function getZenny(): int {
			return $this->zenny;
		}

		public function setZenny(int $zenny): static {
			$this->zenny = $zenny;
			return $this;
		}

		public function getHunterRankPoints(): int {
			return $this->hunterRankPoints;
		}

		public function setHunterRankPoints(int $hunterRankPoints): static {
			$this->hunterRankPoints = $hunterRankPoints;
			return $this;
		}

		public function getGuildPoints(): int {
			return $this->guildPoints;
		}

		public function setGuildPoints(int $guildPoints): static {
			$this->guildPoints = $guildPoints;
			return $this;
		}

		/**
		 * @return Collection<MissionItemReward>&Selectable<MissionItemReward>
		 */
		public function getItems(): Selectable&Collection {
			return $this->items;
		}

		public function addItem(Item $item, int $amount, int $chance): MissionItemReward {
			$itemReward = new MissionItemReward($this, $item, $amount, $chance);
			$this->getItems()->add($itemReward);

			return $itemReward;
		}
	}