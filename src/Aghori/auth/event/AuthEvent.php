<?php

namespace Aghori\auth\event;

use pocketmine\event\player\PlayerEvent;
use pocketmine\Player;

abstract class AuthEvent extends PlayerEvent {
	
	protected $cancelMessage = '';
	
	public function __construct(Player $player) {
		$this->player = $player;
	}
	
	public function getCancelMessage() : string {
		return $this->cancelMessage;
	}
	
	public function setCancelMessage(string $cancelMessage) : void {
		$this->cancelMessage = $cancelMessage;
	}
}

?>