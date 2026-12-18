<?php
	namespace App\Import\Models\Missions;

	use App\Entity\Missions\Mission;
	use App\Entity\Missions\MissionChapter;
	use App\Game\MissionKind;
	use App\I18n\Locale;
	use App\Import\Models\DescriptionTranslationsTrait;
	use App\Import\Models\IdentifiedTrait;
	use Symfony\Component\Serializer\Attribute\DiscriminatorMap;

	#[DiscriminatorMap('kind', [
		MissionKind::Main->value => ActivityMissionModel::class,
		MissionKind::Side->value => ActivityMissionModel::class,
		MissionKind::Extra->value => ActivityMissionModel::class,
		MissionKind::Optional->value => QuestMissionModel::class,
		MissionKind::Assignment->value => QuestMissionModel::class,
	])]
	abstract class MissionModel {
		use IdentifiedTrait;
		use DescriptionTranslationsTrait;

		/**
		 * @var array<Locale::*, string>
		 */
		public array $titles;

		public MissionKind $kind;

		public ?MissionChapter $chapter;

		public int $sort;

		public ?ObjectiveModel $objective;

		public ?MissionRewardsModel $rewards = null;

		public abstract function createMission(): Mission;
	}