<?php
	namespace App\Import\Models;

	use App\Game\MonsterKind;
	use App\Game\Species;
	use App\I18n\Locale;
	use Symfony\Component\Serializer\Attribute\DiscriminatorMap;
	use Symfony\Component\Serializer\Attribute\SerializedName;

	#[DiscriminatorMap(
		typeProperty: 'kind',
		mapping: [
			MonsterKind::Large->value => LargeMonsterModel::class,
			MonsterKind::Small->value => SmallMonsterModel::class,
		]
	)]
	abstract class MonsterModel {
		use IdentifiedTrait;
		use NameTranslationsTrait;
		use DescriptionTranslationsTrait;

		public MonsterKind $kind;

		public Species $species;

		/**
		 * @var array<Locale::*, string>
		 */
		public array $features;

		#[SerializedName('base_health')]
		public int $baseHealth;

		/**
		 * @var int[]
		 */
		public array $locations;

		/**
		 * @var MonsterPartModel[]
		 */
		public array $parts;

		/**
		 * @var MonsterRewardModel[]
		 */
		public array $rewards;
	}