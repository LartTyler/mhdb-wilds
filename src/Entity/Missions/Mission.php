<?php
	namespace App\Entity\Missions;

	use App\Entity\EntityTrait;
	use App\Entity\GameIdTrait;
	use App\Game\MissionKind;
	use DaybreakStudios\RestBundle\Entity\AsCrudEntity;
	use DaybreakStudios\Utility\DoctrineEntities\EntityInterface;
	use Doctrine\DBAL\Types\Types;
	use Doctrine\ORM\Mapping as ORM;
	use Dunglas\DoctrineJsonOdm\Type\JsonDocumentType;
	use Gedmo\Mapping\Annotation\Translatable;

	#[ORM\Entity]
	#[ORM\Table(name: 'missions')]
	#[ORM\UniqueConstraint(columns: ['kind', 'game_id'])]
	#[ORM\InheritanceType('SINGLE_TABLE')]
	#[ORM\DiscriminatorColumn(name: 'kind', enumType: MissionKind::class)]
	#[ORM\DiscriminatorMap([
		MissionKind::Main->value => MainMission::class,
		MissionKind::Side->value => SideMission::class,
		MissionKind::Extra->value => ExtraMission::class,
		MissionKind::Optional->value => OptionalMission::class,
		MissionKind::Assignment->value => AssignmentMission::class,
	])]
	#[AsCrudEntity(
		basePath: '/missions',
		strict: [
			'objective' => [
				'mission' => [
					'*',
					'-id',
				],
				'location' => [
					'*',
					'-id',
					'-name',
				],
				'target' => [
					'mission' => [
						'*',
						'-id',
					],
					'monster' => [
						'*',
						'-id',
						'-gameId',
						'-kind',
						'-species',
						'-name',
					]
				],
			],
			'rewards' => [
				'items' => [
					'rewards',
					'item' => [
						'recipes',
					],
				],
			],
		],
	)]
	abstract class Mission implements EntityInterface {
		use EntityTrait;
		use GameIdTrait;

		protected MissionKind $kind;

		#[Translatable]
		#[ORM\Column(nullable: true)]
		protected ?string $title = null;

		#[Translatable]
		#[ORM\Column(type: Types::TEXT, nullable: true)]
		protected ?string $description = null;

		#[ORM\Column(type: JsonDocumentType::NAME, nullable: true, options: ['jsonb' => true])]
		protected ?MissionChapter $chapter = null;

		#[ORM\Column(options: ['unsigned' => true])]
		protected int $sort;

		#[ORM\OneToOne(mappedBy: 'mission', targetEntity: MissionObjective::class, cascade: ['all'], orphanRemoval: true)]
		protected ?MissionObjective $objective = null;

		#[ORM\OneToOne(mappedBy: 'mission', targetEntity: MissionRewards::class, cascade: ['all'], orphanRemoval: true)]
		protected ?MissionRewards $rewards = null;

		protected function __construct(MissionKind $kind, int $gameId, int $sort) {
			$this->kind = $kind;
			$this->gameId = $gameId;
			$this->sort = $sort;
		}

		public function getObjective(): ?MissionObjective {
			return $this->objective;
		}

		public function setObjective(?MissionObjective $objective): static {
			$this->objective = $objective;
			return $this;
		}

		public function getGameId(): int {
			return $this->gameId;
		}

		public function setGameId(int $gameId): static {
			$this->gameId = $gameId;
			return $this;
		}

		public function getKind(): MissionKind {
			return $this->kind;
		}

		public function getTitle(): ?string {
			return $this->title;
		}

		public function setTitle(?string $title): static {
			$this->title = $title;
			return $this;
		}

		public function getDescription(): ?string {
			return $this->description;
		}

		public function setDescription(?string $description): static {
			$this->description = $description;
			return $this;
		}

		public function getSort(): int {
			return $this->sort;
		}

		public function setSort(int $sort): static {
			$this->sort = $sort;
			return $this;
		}

		public function getChapter(): ?MissionChapter {
			return $this->chapter;
		}

		public function setChapter(?MissionChapter $chapter): static {
			$this->chapter = $chapter;
			return $this;
		}

		public function getRewards(): ?MissionRewards {
			return $this->rewards;
		}

		public function setRewards(?MissionRewards $rewards): static {
			$this->rewards = $rewards;
			return $this;
		}
	}