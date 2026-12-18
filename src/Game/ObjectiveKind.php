<?php
	namespace App\Game;

	enum ObjectiveKind: string {
		case Hunt = 'hunt';
		case Kill = 'kill';
		case Capture = 'capture';
		case Collect = 'collect';
		case Transport = 'transport';
		case Arena = 'arena';
		case BossRush = 'boss-rush';
		case Repel = 'repel';
	}
