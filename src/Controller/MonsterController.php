<?php
	namespace App\Controller;

	use App\Entity\Monster;
	use App\Game\MonsterKind;
	use DaybreakStudios\RestBundle\Controller\AbstractApiController;
	use Symfony\Component\HttpFoundation\Request;
	use Symfony\Component\HttpFoundation\Response;
	use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
	use Symfony\Component\Routing\Attribute\Route;

	#[Route(path: '{_locale}/monsters', name: 'monsters.')]
	class MonsterController extends AbstractApiController {
		#[Route(name: 'list', methods: [Request::METHOD_GET])]
		public function list(
			#[MapQueryParameter]
			bool $includeSmallMonsters = false,
		): Response {
			$queryOverrides = [];

			if (!$includeSmallMonsters) {
				$queryOverrides['kind'] = MonsterKind::Large;
			}

			return $this->doList(
				Monster::class,
				queryOverrides: $queryOverrides,
			);
		}
	}