<?php

namespace Aghori\auth\command;

use Aghori\commandAPI\command\Command;

use Aghori\auth\AuthMain;
use Aghori\auth\manager\AuthProviderManager as DB;
use Aghori\auth\event\AuthLoginEvent;

use pocketmine\{Server, Player};

class AuthLoginCommand extends Command {
	
	public function execute(Player $sender, array $arguments) : void {
		$senderName = $sender->getLowerCaseName();
		
        if(!AuthMain::isReg($senderName)){
    	    $sender->sendMessage('§7Вы не прошли регистрацию!');
    	    return;
        }
        
    	if(!isset($arguments['password'])){
    	    $sender->sendMessage('§7Укажите пароль!');
    	    return;
        }
        
        $accountPassword = DB::getPassword($senderName);
        
        if($arguments['password'] != $accountPassword){
        	$sender->sendMessage('§7Пароль не верный!');
            return;
        }
        
        $event = new AuthLoginEvent($sender, $arguments['password'], $accountPassword);
        Server::getInstance()->getPluginManager()->callEvent($event);
        
        if($event->isCancelled()){
        	$sender->sendMessage($event->getCancelMessage());
        }else{   
            if(DB::isAutoLogin($senderName)){
            	$senderAutoLoginHash = AuthMain::getPlayerAutoLoginHash($sender);
                DB::setAutoLoginHash($senderName, $senderAutoLoginHash);
            }
        
            AuthMain::setLogin($senderName, true);  
            $sender->sendMessage('§7Вы §6успешно §7вошли §f§l:§7)');
        }
        
        return;
	}
}

?>