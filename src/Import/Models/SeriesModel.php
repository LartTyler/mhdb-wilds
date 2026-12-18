<?php
	namespace App\Import\Models;

	use JetBrains\PhpStorm\Deprecated;
	use Symfony\Component\Serializer\Attribute\SerializedName;

	class SeriesModel {
		use IdentifiedTrait;
		use NameTranslationsTrait;

		public int $rarity;

		#[SerializedName("set_bonus_id")]
		public ?int $setBonusId;

		#[SerializedName("group_bonus_id")]
		public ?int $groupBonusId;

		/**
		 * @var ArmorModel[]
		 */
		public array $pieces;
	}