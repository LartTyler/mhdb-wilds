<?php
	namespace App\Game;

	enum MissionKind: string {
		case Main = 'main';
		case Side = 'side';
		case Extra = 'extra';
		case Optional = 'optional';
		case Assignment = 'assignment';
	}
