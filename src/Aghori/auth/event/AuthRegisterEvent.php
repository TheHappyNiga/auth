<?php

namespace Aghori\auth\event;

use Aghori\auth\event\AuthEvent;

use pocketmine\event\Cancellable;
use pocketmine\Player;

class AuthRegisterEvent extends AuthEvent implements Cancellable {
	
	public static $handlerList = null;
	
	protected string $password;
	
	public function __construct(Player $player, string $password) {
		parent::__construct($player);
		$this->password = $password;
	}
	
	public function getPassword() : string {
		return $this->password;
	}
}

?>