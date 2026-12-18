<?php
	namespace App\Entity\Missions;

	use Doctrine\ORM\Mapping as ORM;

	#[ORM\Embeddable]
	class MissionChapter {
		public int $major;

		public ?int $minor;

		public function getMajor(): int {
			return $this->major;
		}

		public function setMajor(int $major): static {
			$this->major = $major;
			return $this;
		}

		public function getMinor(): ?int {
			return $this->minor;
		}

		public function setMinor(?int $minor): static {
			$this->minor = $minor;
			return $this;
		}
	}