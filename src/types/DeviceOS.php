<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types;

enum DeviceOS : int{

	case UNKNOWN = -1;
	case GOOGLE = 1;
	case IOS = 2;
	case OSX = 3;
	case AMAZON = 4;
	case WIN32 = 5;
	case DEDICATED = 6;
	case SONY = 11;
	case NINTENDO = 12;
	case XBOX = 13;
	case LINUX = 15;
}
