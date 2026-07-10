<?php

namespace Aghori\auth\event;

use Aghori\auth\event\AuthEvent;

use pocketmine\event\Cancellable;

class AuthChangeLoginModeEvent extends AuthEvent implements Cancellable {
	
	public static $handlerList = null;
	
}

?>