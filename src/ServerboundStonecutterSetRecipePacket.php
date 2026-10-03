<?php

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\DataPacket;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\ServerboundPacket;

class ServerboundStonecutterSetRecipePacket extends DataPacket implements ServerboundPacket{
	public const NETWORK_ID = ProtocolInfo::SERVERBOUND_STONECUTTER_SET_RECIPE_PACKET;

	private int $containerId;
	private int $recipeIndex;

	public function getContainerId() : int{ return $this->containerId; }
	public function getRecipeIndex() : int{ return $this->recipeIndex; }

	public static function create(
		int $containerId,
		int $recipeIndex,
	): self{
		$result = new self();
		$result->containerId = $containerId;
		$result->recipeIndex = $recipeIndex;
		return $result;
	}

	protected function decodePayload(ByteBufferReader $in) : void{
		$this->containerId = Byte::readUnsigned($in);
		$this->recipeIndex = VarInt::readSignedInt($in);

	}

	protected function encodePayload(ByteBufferWriter $out) : void{
    	Byte::writeUnsigned($out, $this->containerId);
		VarInt::writeSignedInt($out, $this->recipeIndex);
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleServerboundStonecutterSetRecipePacket($this);
	}
}