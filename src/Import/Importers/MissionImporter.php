<?php
	namespace App\Import\Importers;

	use App\Entity\Item;
	use App\Entity\Location;
	use App\Entity\Missions\ActivityMission;
	use App\Entity\Missions\ActivityMissionTask;
	use App\Entity\Missions\Mission;
	use App\Entity\Missions\MissionObjective;
	use App\Entity\Missions\MissionRewards;
	use App\Entity\Missions\MonsterObjectiveTarget;
	use App\Entity\Missions\ObjectiveRequirements;
	use App\Entity\Missions\QuestMission;
	use App\Entity\Monster;
	use App\Import\AsImporter;
	use App\Import\ImportContext;
	use App\Import\ImportException;
	use App\Import\Models\Missions\ActivityMissionModel;
	use App\Import\Models\Missions\MissionModel;
	use App\Import\Models\Missions\MonsterObjectiveTargetModel;
	use App\Import\Models\Missions\QuestMissionModel;
	use Gedmo\Translatable\Entity\Translation;
	use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

	#[AsImporter]
	class MissionImporter extends AbstractImporter {
		public function __invoke(ImportContext $context): void {
			$path = $context->path('Missions.json');
			$importData = $this->serializer->deserialize(file_get_contents($path), MissionModel::class . '[]', 'json');

			$strings = $this->entityManager->getRepository(Translation::class);

			$context->progressStart(count($importData));

			/** @var int[] $visited */
			$visited = [];
			$missionRepository = $this->entityManager->getRepository(Mission::class);

			/** @var MissionModel $data */
			foreach ($importData as $data) {
				$context->progressAdvance();

				$visited[] = $data->id;

				$mission = $missionRepository->findOneBy(
					[
						'gameId' => $data->id,
					],
				);

				if (!$mission) {
					$mission = $data->createMission();
				}

				$mission
					->setSort($data->sort)
					->setChapter($data->chapter);

				foreach ($data->titles as $locale => $title) {
					$strings->translate($mission, 'title', $locale, $title);
				}

				foreach ($data->descriptions as $locale => $description) {
					$strings->translate($mission, 'description', $locale, $description);
				}

				if (!$data->objective) {
					$mission->setObjective(null);
				} else {
					$location = $this->entityManager->getRepository(Location::class)->findOneBy(
						[
							'gameId' => $id = $data->objective->location,
						],
					);

					if (!$location) {
						throw ImportException::notFound('location', 'gameId', $id, 'missions');
					}

					$requirements = (new ObjectiveRequirements($data->objective->requirements->maxPlayers))
						->setHunterRank($data->objective->requirements->hunterRank);

					$objective = new MissionObjective($mission, $data->objective->kind, $requirements, $location);
					$targetData = $data->objective->target;

					if ($targetData instanceof MonsterObjectiveTargetModel) {
						$monster = $this->entityManager->getRepository(Monster::class)->findOneBy(
							[
								'gameId' => $id = $targetData->values[0]->monsterId,
							],
						);

						if (!$monster) {
							throw ImportException::notFound('monster', 'gameId', $id, 'mission target');
						}

						$objective->setTarget(
							new MonsterObjectiveTarget(
								$objective,
								$monster,
								$targetData->values[0]->count,
							),
						);
					} else {
						throw ImportException::invalidValue('objective target kind', $targetData->kind);
					}

					$mission->setObjective($objective);
				}

				if ($rewardData = $data->rewards) {
					$rewards = $mission->getRewards();

					if (!$rewards) {
						$rewards = new MissionRewards(
							$mission,
							$rewardData->zenny,
							$rewardData->hunterRankPoints,
							$rewardData->guildPoints,
						);

						$mission->setRewards($rewards);
					} else {
						$rewards
							->setZenny($rewardData->zenny)
							->setHunterRankPoints($rewardData->hunterRankPoints)
							->setGuildPoints($rewardData->guildPoints);
					}

					$rewards->getItems()->clear();

					foreach ($data->rewards->items as $itemData) {
						$item = $this->entityManager->getRepository(Item::class)->findOneBy([
							'gameId' => $id = $itemData->itemId,
						]);

						if (!$item) {
							throw ImportException::notFound('item', 'gameId', $id, 'mission rewards');
						}

						$rewards->addItem($item, $itemData->amount, $itemData->chance);
					}
				} else {
					$mission->setRewards(null);
				}

				if ($data instanceof QuestMissionModel) {
					assert($mission instanceof QuestMission);

					$mission
						->setLives($data->lives)
						->setTimeLimitMinutes($data->timeLimitMinutes)
						->setIcon($data->icon)
						->setLevel($data->level);

					foreach ($data->clientNames as $locale => $clientName) {
						$strings->translate($mission, 'clientName', $locale, $clientName);
					}
				} else if ($data instanceof ActivityMissionModel) {
					assert($mission instanceof ActivityMission);

					$mission->getTasks()->clear();

					foreach ($data->tasks as $taskData) {
						$task = new ActivityMissionTask($mission);

						foreach ($taskData->labels as $locale => $label) {
							$strings->translate($task, 'label', $locale, $label);
						}
					}
				} else {
					throw new \InvalidArgumentException('Unrecognized model class ' . $data::class);
				}
			}

			$missionRepository->createQueryBuilder('mission')
				->delete()
				->where('mission.gameId NOT IN (:visited)')
				->setParameter('visited', $visited)
				->getQuery()
				->execute();

			$context->progressFinish();
		}
	}