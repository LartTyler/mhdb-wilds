<?php
	namespace App\Import\Models\Missions;

	use App\Game\ObjectiveTargetKind;
	use Symfony\Component\Serializer\Attribute\DiscriminatorMap;

	#[DiscriminatorMap('kind', [
		ObjectiveTargetKind::Monster->value => MonsterObjectiveTargetModel::class,
	])]
	abstract class ObjectiveTargetModel {
		public ObjectiveTargetKind $kind;
	}