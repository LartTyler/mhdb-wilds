<?php
	namespace App\Game;

	enum MissionIconKind: string {
		case None = 'none';
		case Quest = 'quest';
		case GuildMark = 'guild-mark';
		case QuestionMark = 'question-mark';
	}
