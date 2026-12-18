<?php
	namespace App\Entity;

	use App\Game\MonsterKind;
	use App\Game\Species;
	use App\Game\VariantKind;
	use Doctrine\Common\Collections\ArrayCollection;
	use Doctrine\Common\Collections\Collection;
	use Doctrine\Common\Collections\Criteria;
	use Doctrine\Common\Collections\Selectable;
	use Doctrine\DBAL\Types\Types;
	use Doctrine\ORM\Mapping as ORM;
	use Gedmo\Mapping\Annotation\Translatable;

	#[ORM\Entity]
	class LargeMonster extends Monster {
		#[ORM\Embedded]
		protected MonsterSize $size;

		#[Translatable]
		#[ORM\Column(type: Types::TEXT, nullable: true)]
		protected ?string $tips = null;

		/**
		 * @var Selectable<MonsterResistance>&Collection<MonsterResistance>
		 */
		#[ORM\OneToMany(mappedBy: 'monster', targetEntity: MonsterResistance::class, cascade: ['all'], orphanRemoval: true)]
		protected Collection&Selectable $resistances;

		/**
		 * @var Selectable<MonsterWeakness>&Collection<MonsterWeakness>
		 */
		#[ORM\OneToMany(mappedBy: 'monster', targetEntity: MonsterWeakness::class, cascade: ['all'], orphanRemoval: true)]
		protected Collection&Selectable $weaknesses;

		/**
		 * @var Selectable<MonsterVariant>&Collection<MonsterVariant>
		 */
		#[ORM\OneToMany(mappedBy: 'monster', targetEntity: MonsterVariant::class, cascade: ['all'], orphanRemoval: true)]
		protected Collection&Selectable $variants;

		public function __construct(int $gameId, Species $species, string $name) {
			parent::__construct($gameId, MonsterKind::Large, $species, $name);

			$this->size = new MonsterSize();
			$this->resistances = new ArrayCollection();
			$this->weaknesses = new ArrayCollection();
			$this->variants = new ArrayCollection();
		}

		public function getSize(): MonsterSize {
			return $this->size;
		}

		/**
		 * @return Collection<MonsterResistance>&Selectable<MonsterResistance>
		 */
		public function getResistances(): Selectable&Collection {
			return $this->resistances;
		}

		/**
		 * @return Collection<MonsterWeakness>&Selectable<MonsterWeakness>
		 */
		public function getWeaknesses(): Selectable&Collection {
			return $this->weaknesses;
		}

		public function getTips(): ?string {
			return $this->tips;
		}

		public function setTips(?string $tips): static {
			$this->tips = $tips;
			return $this;
		}

		/**
		 * @return Collection<MonsterVariant>&Selectable<MonsterVariant>
		 */
		public function getVariants(): Selectable&Collection {
			return $this->variants;
		}

		public function getVariant(VariantKind $kind): ?MonsterVariant {
			$criteria = Criteria::create()
				->where(Criteria::expr()->eq('kind', $kind))
				->setMaxResults(1);

			return $this->getVariants()->matching($criteria)->first() ?: null;
		}

		/**
		 * @param VariantKind[] $kinds
		 *
		 * @return $this
		 */
		public function removeOrphanedVariants(array $kinds): static {
			$criteria = Criteria::create()->where(Criteria::expr()->notIn('kind', $kinds));
			$matching = $this->getVariants()->matching($criteria);

			foreach ($matching as $key => $_)
				$this->getVariants()->remove($key);

			return $this;
		}
	}