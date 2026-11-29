<?php

namespace pocketmine\network\mcpe\protocol\types;

enum GameType : int{

	case UNDEFINED = -1;
	case SURVIVAL = 0;
	case CREATIVE = 1;
	case ADVENTURE = 2;
	case DEFAULT = 5;
	case SPECTATOR = 6;
}
