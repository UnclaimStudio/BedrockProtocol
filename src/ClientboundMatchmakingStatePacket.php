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

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;

class ClientboundMatchmakingStatePacket extends DataPacket implements ClientboundPacket{

	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_MATCHMAKING_STATE_PACKET;
	private string $state;
	private string $destinationName;

	public function getDestinationName() : string{
		return $this->destinationName;
	}

	public function getState() : string{
		return $this->state;
	}

	public static function create(
		string $state,
		string $destinationName,
	) : self{
		$result = new self;
		$result->state = $state;
		$result->destinationName = $destinationName;
		return $result;
	}
	/**
	 * @inheritDoc
	 */
	protected function decodePayload(ByteBufferReader $in) : void{
		$this->state = CommonTypes::getString($in);
		$this->destinationName = CommonTypes::getString($in);
	}

	/**
	 * @inheritDoc
	 */
	protected function encodePayload(ByteBufferWriter $out) : void{
		CommonTypes::putString($out, $this->state);
		CommonTypes::putString($out, $this->destinationName);
	}

	/**
	 * @inheritDoc
	 */
	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundMatchmakingStatePacket($this);
	}
}
