<?php
	namespace App\Import\Models\Missions;

	use Symfony\Component\Serializer\Attribute\SerializedName;

	class MissionRewardsModel {
		public int $zenny;

		#[SerializedName('hunter_rank_points')]
		public int $hunterRankPoints;

		#[SerializedName('guild_points')]
		public int $guildPoints;

		/**
		 * @var MissionItemRewardModel[]
		 */
		public array $items;
	}