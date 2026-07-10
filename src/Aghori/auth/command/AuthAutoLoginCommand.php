<?php

namespace Aghori\auth\command;

use Aghori\commandAPI\command\Command;

use Aghori\auth\AuthMain;
use Aghori\auth\manager\AuthProviderManager as DB;
use Aghori\auth\event\AuthChangeLoginModeEvent;

use pocketmine\{Server, Player};

class AuthAutoLoginCommand extends Command {
	
	public function execute(Player $sender, array $arguments) : void {
		$senderName = $sender->getLowerCaseName();
        
        $event = new AuthChangeLoginModeEvent($sender);
        Server::getInstance()->getPluginManager()->callEvent($event);
        
        if($event->isCancelled()){
        	$sender->sendMessage($event->getCancelMessage());
        }else{
        	$autoLogin = (DB::isAutoLogin($senderName)) ? false : true;
    
            DB::setAutoLogin($senderName, $autoLogin);
        
            if($autoLogin == true){
            	$senderAutoLoginHash = AuthMain::getPlayerAutoLoginHash($sender);
            	DB::setAutoLoginHash($senderName, $senderAutoLoginHash);
            }
        
            $stringAutoLogin = ($autoLogin == true) ? 'включен' : 'отключен';
      
            $sender->sendMessage("§7Авто-вход §6{$stringAutoLogin}§7!");
        }
        
        return;
	}
}

?>