<?php

namespace Aghori\auth\command;

use Aghori\commandAPI\command\Command;

use Aghori\auth\AuthMain;
use Aghori\auth\manager\AuthProviderManager as DB;
use Aghori\auth\event\AuthChangePasswordEvent;

use pocketmine\{Server, Player};

class AuthChangePasswordCommand extends Command {
	
	public function execute(Player $sender, array $arguments) : void {
		$senderName = $sender->getLowerCaseName();
		
		if(!AuthMain::isReg($senderName)){
    	    $sender->sendMessage('§7Вы не прошли регистрацию!');
    	    return;
        }
		
		if(!AuthMain::isLogin($senderName)){
			$sender->sendMessage('§7Для начала авторизируйтесь!');
    	    return;
		}
		
    	if(!isset($arguments['oldPassword'])){
    	    $sender->sendMessage('§7Укажите старый пароль!');
    	    return;
        }
    
        $accountPassword = DB::getPassword($senderName);
        
        if($arguments['oldPassword'] != $accountPassword){
        	$sender->sendMessage('§7Пароль не верный!');
        	return;
        }
    
    	if(!isset($arguments['newPassword'])){
    	    $sender->sendMessage('§7Укажите новый пароль!');
    	    return;
        }
        
        if(!isset($arguments['repeatPassword'])){
        	$sender->sendMessage('§7Повторите новый пароль!');
    	    return;
        }
        
        if($arguments['newPassword'] != $arguments['repeatPassword']){
        	$sender->sendMessage('§7Пароли не совпадают!');
        	return;
        }
        
        if(!AuthMain::isValidPassword($arguments['newPassword'])){
        	$sender->sendMessage('§7Используйте только латинские буквы и цифры!');
        	return;
        }
        
        $event = new AuthChangePasswordEvent($sender, $arguments['oldPassword'], $accountPassword, $arguments['newPassword']);
        Server::getInstance()->getPluginManager()->callEvent($event);
        
        if($event->isCancelled()){
        	$sender->sendMessage($event->getCancelMessage());
        }else{
            DB::setPassword($senderName, $arguments['newPassword']);
            $sender->sendMessage('§7Вы §6успешно §7сменили пароль! Ваш новый пароль: §6' . $arguments['newPassword']);
        }
        
        return;
	}
}

?>