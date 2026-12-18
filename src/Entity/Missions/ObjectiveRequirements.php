<?php
	namespace App\Entity\Missions;

	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Embeddable]
	class ObjectiveRequirements {
		public int $maxPlayers;

		public ?int $hunterRank;

		public function __construct(int $maxPlayers) {
			$this->maxPlayers = $maxPlayers;
		}

		public function getMaxPlayers(): int {
			return $this->maxPlayers;
		}

		public function setMaxPlayers(int $maxPlayers): static {
			$this->maxPlayers = $maxPlayers;
			return $this;
		}

		public function getHunterRank(): ?int {
			return $this->hunterRank;
		}

		public function setHunterRank(?int $hunterRank): static {
			$this->hunterRank = $hunterRank;
			return $this;
		}
	}