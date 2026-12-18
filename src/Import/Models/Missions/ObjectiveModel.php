<?php
	namespace App\Import\Models\Missions;

	use App\Entity\Missions\ObjectiveRequirements;
	use App\Game\ObjectiveKind;

	class ObjectiveModel {
		public ObjectiveKind $kind;
		public ObjectiveRequirementsModel $requirements;
		public ObjectiveTargetModel $target;
		public int $location;
	}