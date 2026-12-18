<?php
	namespace App\Entity;

	use App\Game\Element;
	use App\Game\MonsterKind;
	use App\Game\Species;
	use App\Game\VariantKind;
	use DaybreakStudios\RestBundle\Entity\AsCrudEntity;
	use DaybreakStudios\Utility\DoctrineEntities\EntityInterface;
	use Doctrine\Common\Collections\ArrayCollection;
	use Doctrine\Common\Collections\Collection;
	use Doctrine\Common\Collections\Criteria;
	use Doctrine\Common\Collections\Selectable;
	use Doctrine\DBAL\Types\Types;
	use Doctrine\ORM\Mapping as ORM;
	use Gedmo\Mapping\Annotation\Translatable;

	#[ORM\Entity]
	#[ORM\Table(name: 'monsters')]
	#[ORM\InheritanceType('SINGLE_TABLE')]
	#[ORM\DiscriminatorColumn(name: 'kind', enumType: MonsterKind::class)]
	#[ORM\DiscriminatorMap([
		MonsterKind::Large->value => LargeMonster::class,
		MonsterKind::Small->value => SmallMonster::class,
	])]
	#[AsCrudEntity(
		basePath: '/monsters',
		method: [
			AsCrudEntity::METHOD_READ,
		],
		strict: [
			'locations' => [
				'camps',
			],
		]
	)]
	class Monster implements EntityInterface {
		use EntityTrait;
		use GameIdTrait;

		protected MonsterKind $kind;

		#[ORM\Column(enumType: Species::class)]
		protected Species $species;

		#[Translatable]
		#[ORM\Column(nullable: true)]
		protected ?string $name;

		#[Translatable]
		#[ORM\Column(type: Types::TEXT, nullable: true)]
		protected ?string $description = null;

		#[Translatable]
		#[ORM\Column(type: Types::TEXT, nullable: true)]
		protected ?string $features = null;

		#[ORM\Column(options: ['unsigned' => true])]
		protected int $baseHealth = 0;

		/**
		 * @var Selectable<Ailment>&Collection<Ailment>
		 */
		#[ORM\ManyToMany(targetEntity: Ailment::class)]
		#[ORM\JoinTable(name: 'monster_ailments')]
		protected Collection&Selectable $ailments;

		/**
		 * @var Selectable<Location>&Collection<Location>
		 */
		#[ORM\ManyToMany(targetEntity: Location::class)]
		#[ORM\JoinTable(name: 'monster_locations')]
		protected Collection&Selectable $locations;

		/**
		 * @var Selectable<MonsterReward>&Collection<MonsterReward>
		 */
		#[ORM\OneToMany(mappedBy: 'monster', targetEntity: MonsterReward::class, cascade: ['all'], orphanRemoval: true)]
		protected Collection&Selectable $rewards;

		/**
		 * @var Selectable<MonsterPart>&Collection<MonsterPart>
		 */
		#[ORM\OneToMany(mappedBy: 'monster', targetEntity: MonsterPart::class, cascade: ['all'], orphanRemoval: true)]
		protected Collection&Selectable $parts;

		/**
		 * @var Element[]
		 */
		#[ORM\Column(enumType: Element::class)]
		protected array $elements = [];

		protected function __construct(int $gameId, MonsterKind $kind, Species $species, string $name) {
			$this->gameId = $gameId;
			$this->kind = $kind;
			$this->species = $species;
			$this->name = $name;

			$this->ailments = new ArrayCollection();
			$this->locations = new ArrayCollection();
			$this->rewards = new ArrayCollection();
			$this->parts = new ArrayCollection();
		}

		public function getKind(): MonsterKind {
			return $this->kind;
		}

		public function getSpecies(): Species {
			return $this->species;
		}

		public function setSpecies(Species $species): static {
			$this->species = $species;
			return $this;
		}

		public function getName(): ?string {
			return $this->name;
		}

		public function setName(?string $name): static {
			$this->name = $name;
			return $this;
		}

		public function getDescription(): ?string {
			return $this->description;
		}

		public function setDescription(?string $description): static {
			$this->description = $description;
			return $this;
		}

		/**
		 * @return Collection<Ailment>&Selectable<Ailment>
		 */
		public function getAilments(): Selectable&Collection {
			return $this->ailments;
		}

		/**
		 * @return Collection<Location>&Selectable<Location>
		 */
		public function getLocations(): Selectable&Collection {
			return $this->locations;
		}

		/**
		 * @return Collection<MonsterReward>&Selectable<MonsterReward>
		 */
		public function getRewards(): Selectable&Collection {
			return $this->rewards;
		}

		public function addReward(Item $item): MonsterReward {
			$criteria = Criteria::create()
				->where(Criteria::expr()->eq('item', $item))
				->setMaxResults(1);

			$reward = $this->getRewards()->matching($criteria)->first() ?: null;

			if (!$reward) {
				$reward = new MonsterReward($this, $item);
				$this->getRewards()->add($reward);
			}

			return $reward;
		}

		/**
		 * @return Element[]
		 */
		public function getElements(): array {
			return $this->elements;
		}

		/**
		 * @param Element[] $elements
		 *
		 * @return $this
		 */
		public function setElements(array $elements): static {
			$this->elements = $elements;
			return $this;
		}

		public function getFeatures(): ?string {
			return $this->features;
		}

		public function setFeatures(?string $features): static {
			$this->features = $features;
			return $this;
		}

		public function getBaseHealth(): int {
			return $this->baseHealth;
		}

		public function setBaseHealth(int $baseHealth): static {
			$this->baseHealth = $baseHealth;
			return $this;
		}

		/**
		 * @return Collection<MonsterPart>&Selectable<MonsterPart>
		 */
		public function getParts(): Selectable&Collection {
			return $this->parts;
		}

		public function getPart(string $kind): ?MonsterPart {
			$criteria = Criteria::create()
				->where(Criteria::expr()->eq('part', $kind))
				->setMaxResults(1);

			return $this->getParts()->matching($criteria)->first() ?: null;
		}
	}