<?php

namespace Aghori\auth\event;

use Aghori\auth\event\AuthEvent;

use pocketmine\event\Cancellable;
use pocketmine\Player;

class AuthLoginEvent extends AuthEvent implements Cancellable {
	
	public static $handlerList = null;
	
	protected string $password;
	protected string $accountPassword;
	
	public function __construct(Player $player, string $password, string $accountPassword) {
		parent::__construct($player);
		$this->password = $password;
		$this->accountPassword = $accountPassword;
	}
	
	public function getPassword() : string {
		return $this->password;
	}
	
	public function getAccountPassword() : string {
		return $this->accountPassword;
	}
}

?>