<?php
	namespace App\Import\Models\Missions;

	use Symfony\Component\Serializer\Attribute\SerializedName;

	class MissionItemRewardModel {
		#[SerializedName('item_id')]
		public int $itemId;
		public int $amount;
		public int $chance;
	}