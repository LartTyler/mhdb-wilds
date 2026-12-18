<?php
	namespace App\Entity\Missions;

	use App\Game\MissionIconKind;
	use App\Game\MissionKind;
	use Doctrine\ORM\Mapping as ORM;
	use Gedmo\Mapping\Annotation\Translatable;

	#[ORM\Entity]
	class QuestMission extends Mission {
		#[Translatable]
		#[ORM\Column(nullable: true)]
		private ?string $clientName = null;

		#[ORM\Column(options: ['unsigned' => true])]
		private int $level;

		#[ORM\Column]
		private MissionIconKind $icon;

		#[ORM\Column(options: ['unsigned' => true])]
		private int $timeLimitMinutes;

		#[ORM\Column(options: ['unsigned' => true])]
		private int $lives;

		public function __construct(
			MissionKind $kind,
			int $gameId,
			int $sort,
			int $level,
			MissionIconKind $icon,
			int $timeLimitMinutes,
			int $lives,
		) {
			parent::__construct($kind, $gameId, $sort);

			$this->level = $level;
			$this->icon = $icon;
			$this->timeLimitMinutes = $timeLimitMinutes;
			$this->lives = $lives;
		}

		public function getClientName(): ?string {
			return $this->clientName;
		}

		public function setClientName(?string $clientName): static {
			$this->clientName = $clientName;
			return $this;
		}

		public function getLevel(): int {
			return $this->level;
		}

		public function setLevel(int $level): static {
			$this->level = $level;
			return $this;
		}

		public function getIcon(): MissionIconKind {
			return $this->icon;
		}

		public function setIcon(MissionIconKind $icon): static {
			$this->icon = $icon;
			return $this;
		}

		public function getTimeLimitMinutes(): int {
			return $this->timeLimitMinutes;
		}

		public function setTimeLimitMinutes(int $timeLimitMinutes): static {
			$this->timeLimitMinutes = $timeLimitMinutes;
			return $this;
		}

		public function getLives(): int {
			return $this->lives;
		}

		public function setLives(int $lives): static {
			$this->lives = $lives;
			return $this;
		}

		public static function optional(
			int $gameId,
			int $sort,
			int $level,
			MissionIconKind $icon,
			int $timeLimitMinutes,
			int $lives,
		): static {
			return new static(MissionKind::Optional, $gameId, $sort, $level, $icon, $timeLimitMinutes, $lives);
		}

		public static function assignment(
			int $gameId,
			int $sort,
			int $level,
			MissionIconKind $icon,
			int $timeLimitMinutes,
			int $lives,
		): static {
			return new static(MissionKind::Optional, $gameId, $sort, $level, $icon, $timeLimitMinutes, $lives);
		}
	}