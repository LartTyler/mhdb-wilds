<?php
	namespace App\Import\Models;

	class LargeMonsterModel extends MonsterModel {
		/**
		 * @var VariantModel[]
		 */
		public ?array $variants;

		/**
		 * @var array<Locale::*, string>
		 */
		public ?array $tips;

		public MonsterSizeModel $size;

		/**
		 * @var MonsterWeaknessModel[]
		 */
		public array $weaknesses;

		/**
		 * @var MonsterResistanceModel[]
		 */
		public array $resistances;
	}