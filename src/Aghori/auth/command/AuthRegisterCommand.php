<?php

namespace Aghori\auth\command;

use Aghori\commandAPI\command\Command;

use Aghori\auth\AuthMain;
use Aghori\auth\manager\AuthProviderManager as DB;
use Aghori\auth\event\AuthRegisterEvent;

use pocketmine\{Server, Player};

class AuthRegisterCommand extends Command {
	
	public function execute(Player $sender, array $arguments) : void {
		$senderName = $sender->getLowerCaseName();
		
		if(AuthMain::isReg($senderName)){
			$sender->sendMessage('§7Вы уже прошли регестрацию!');
    	    return;
        }
        
    	if(!isset($arguments['password'])){
            $sender->sendMessage('§7Придумайте пароль!');
    	    return;
        }
    
    	if(!isset($arguments['repeatPassword'])){
    	    $sender->sendMessage('§7Повторите пароль!');
    	    return;
        }
        
        if($arguments['password'] != $arguments['repeatPassword']){
        	$sender->sendMessage('§7Пароли не совпадают!');
        	return;
        }
        
        if(!AuthMain::isValidPassword($arguments['password'])){
        	$sender->sendMessage('§7Используйте только латинские буквы и цифры!');
        	return;
        }
        
        $event = new AuthRegisterEvent($sender, $arguments['password']);
        Server::getInstance()->getPluginManager()->callEvent($event);
        
        if($event->isCancelled()){
        	$sender->sendMessage($event->getCancelMessage());
        }else{
        	DB::reg($senderName, $arguments['password']);
            AuthMain::setLogin($senderName, true);
            AuthMain::setReg($senderName, true);
            
            $sender->sendMessage('§6Успешная §7регистрация, добро пожаловать!');
            $sender->sendMessage('§7Вы можете включить §6автоматический вход §7/autologin');
        }
        
        return;
	}
}

?>