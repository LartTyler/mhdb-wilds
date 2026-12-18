<?php
	namespace App\Import\Models\Missions;

	use Symfony\Component\Serializer\Attribute\SerializedName;

	class MonsterTargetModel {
		#[SerializedName('monster_id')]
		public int $monsterId;
		public int $count;
	}