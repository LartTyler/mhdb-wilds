<?php
	namespace App\Entity\Missions;

	use App\Entity\EntityTrait;
	use App\Entity\Item;
	use DaybreakStudios\Utility\DoctrineEntities\EntityInterface;
	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Entity(readOnly: true)]
	#[ORM\Table(name: 'mission_item_rewards')]
	class MissionItemReward implements EntityInterface {
		use EntityTrait;

		#[ORM\ManyToOne(targetEntity: MissionRewards::class, inversedBy: 'items')]
		#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
		private MissionRewards $rewards;

		#[ORM\ManyToOne(targetEntity: Item::class)]
		#[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
		private Item $item;

		#[ORM\Column(options: ['unsigned' => true])]
		private int $amount;

		#[ORM\Column(options: ['unsigned' => true])]
		private int $chance;

		public function __construct(MissionRewards $rewards, Item $item, int $amount, int $chance) {
			$this->rewards = $rewards;
			$this->item = $item;
			$this->amount = $amount;
			$this->chance = $chance;
		}

		public function getRewards(): MissionRewards {
			return $this->rewards;
		}

		public function getItem(): Item {
			return $this->item;
		}

		public function getAmount(): int {
			return $this->amount;
		}

		public function getChance(): int {
			return $this->chance;
		}
	}