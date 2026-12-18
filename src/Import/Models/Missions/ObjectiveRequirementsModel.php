<?php
	namespace App\Import\Models\Missions;

	use Symfony\Component\Serializer\Attribute\SerializedName;

	class ObjectiveRequirementsModel {
		#[SerializedName('max_players')]
		public int $maxPlayers;

		#[SerializedName('hunter_rank')]
		public ?int $hunterRank;
	}