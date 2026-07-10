<?php

namespace Aghori\auth\handler;

use Aghori\auth\AuthMain;
use Aghori\auth\manager\AuthProviderManager as DB;

use pocketmine\event\Listener;
use pocketmine\event\block\{BlockEvent, BlockPlaceEvent, BlockBreakEvent, ItemFrameDropItemEvent};
use pocketmine\event\entity\{EntityDamageEvent, EntityDamageByEntityEvent};
use pocketmine\event\player\{PlayerEvent, PlayerPreLoginEvent, PlayerJoinEvent, PlayerInteractEvent, PlayerChatEvent, PlayerCommandPreprocessEvent, PlayerDropItemEvent, PlayerFishEvent, PlayerGlassBottleEvent , PlayerExperienceChangeEvent, PlayerHungerChangeEvent, PlayerItemConsumeEvent, PlayerItemHeldEvent, PlayerMoveEvent, PlayerPickupExpOrbEvent};                         

final class AuthEventHandler implements Listener {
	
	private AuthMain $plugin;
	
	public function __construct(AuthMain $plugin) {
		$this->plugin = $plugin;
	}

    public function atPreLogin(PlayerPreLoginEvent $event) : void {
    	$player = $event->getPlayer();
        $playerName = $player->getLowerCaseName();
        
        AuthMain::setLogin($playerName, false);
        AuthMain::setReg($playerName, DB::isReg($playerName));
    }
    
    public function atJoin(PlayerJoinEvent $event) : void {
    	$player = $event->getPlayer();
        $playerName = $player->getLowerCaseName();
    
        if(!AuthMain::isReg($playerName)){
            $player->sendMessage('§7Добро пожаловать, для продолжения зарегестрируйтесь!');
            $player->sendMessage('§7Для регистрации введите: /register `§oпароль§r§7` `§oпароль§r§7`');
            return;
        }          
        
        if(DB::isAutoLogin($playerName)){
        	$playerAutoLoginHash = AuthMain::getPlayerAutoLoginHash($player);
            if($playerAutoLoginHash == DB::getAutoLoginHash($playerName)){
                AuthMain::setLogin($playerName, true);
                $player->sendMessage('§7С возвращением! Вы §6вошли §7автоматичесски, пароль вводить не нужно!');
                return;
            }
        }
            	
        $player->sendMessage('§7С возвращением, для продолжения введите пароль!');
        $player->sendMessage('§7Для входа введите: /login `§oпароль§r§7`');
        return;
    }
    
    public function atCommandPreprocess(PlayerCommandPreprocessEvent $event) : void {
    	$player = $event->getPlayer();
        $playerName = $player->getLowerCaseName();
        
    	if(!AuthMain::isLogin($playerName)){
            $command = $event->getCommand();
            if(!in_array($command, ['r', 'reg', 'register', 'l', 'log', 'login'])){
            	$event->setCancelled(true);
                if(AuthMain::isReg($playerName)){
                	$player->sendMessage('§7Что бы использовать эту команду войдите в игру!');
                }else{
                	$player->sendMessage('§7Что бы использовать эту команду зарегестрируйтесь!');
                }
            }
        }
    }
    
    public function atDamage(EntityDamageEvent $event) : void {
    	$entity = $event->getEntity();
        if($entity instanceof Player){
            $player = $entity;
            $playerName = $player->getLowerCaseName();
            if(!AuthMain::isLogin($playerName)){
            	$event->setCancelled(true);
            }
        }
        
        if($event instanceof EntityDamageByEntityEvent){
        	$damager = $event->getDamager();
            if($damager instanceof Player){
                $player = $damager;
                $playerName = $player->getLowerCaseName();
                if(!AuthMain::isLogin($playerName)){
                	$event->setCancelled(true);
                }
            }
        }
    }
    
    public function atInteract(PlayerInteractEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atChat(PlayerChatEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atDropItem(PlayerDropItemEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atFish(PlayerFishEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atGlassBottle(PlayerGlassBottleEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atExperienceChange(PlayerExperienceChangeEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atHungerChange(PlayerHungerChangeEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atItemConsume(PlayerItemConsumeEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atItemHeld(PlayerItemHeldEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atPickupExpOrb(PlayerPickupExpOrbEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atMove(PlayerMoveEvent $event) : void {
    	self::handlePlayerEvent($event);
    }
    
    public function atPlace(BlockPlaceEvent $event) : void {
    	self::handleBlockEvent($event);
    }
    
    public function atBreak(BlockBreakEvent $event) : void {
    	self::handleBlockEvent($event);
    }
    
    public function atFrameDropItem(ItemFrameDropItemEvent $event) : void {
    	self::handleBlockEvent($event);
    }
    
    private static function handlePlayerEvent(PlayerEvent $event) : void {
    	$player = $event->getPlayer();
        $playerName = $player->getLowerCaseName();
        
        if(!AuthMain::isLogin($playerName)){
        	$event->setCancelled(true);
        }
    }
    
    private static function handleBlockEvent(BlockEvent $event) : void {
    	$player = $event->getPlayer();
        $playerName = $player->getLowerCaseName();
        
        if(!AuthMain::isLogin($playerName)){
        	$event->setCancelled(true);
        }
    }
}

?>