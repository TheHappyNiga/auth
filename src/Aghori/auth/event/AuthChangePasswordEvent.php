<?php

namespace Aghori\auth\event;

use Aghori\auth\event\AuthEvent;

use pocketmine\event\Cancellable;
use pocketmine\Player;

class AuthChangePasswordEvent extends AuthEvent implements Cancellable {
	
	public static $handlerList = null;
	
	protected string $password;
	protected string $oldPassword;
	protected string $newPassword;
	
	public function __construct(Player $player, string $password, string $oldPassword, string $newPassword) {
		parent::__construct($player);
		$this->password = $password;
		$this->oldPassword = $oldPassword;
		$this->newPassword = $newPassword;
	}
	
	public function getPassword() : string {
		return $this->password;
	}
	
	public function getOldPassword() : string {
		return $this->oldPassword;
	}
	
	public function getNewPassword() : string {
		return $this->newPassword;
	}
}

?>