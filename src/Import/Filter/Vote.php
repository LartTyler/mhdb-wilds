<?php
	namespace App\Import\Filter;

	enum Vote {
		case ALLOW;
		case DENY;
		case ABSTAIN;
	}
