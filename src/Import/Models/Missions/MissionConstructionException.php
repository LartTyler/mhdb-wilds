<?php
	namespace App\Import\Models\Missions;

	use App\Game\MissionKind;

	class MissionConstructionException extends \Exception {
		public static function incorrectKind(string $class, MissionKind $actual): static {
			return new static(
				sprintf(
					'%s cannot construct a mission entity from kind MissionKind::%s',
					$class,
					$actual->name,
				),
			);
		}
	}