<?php

namespace Aghori\auth; 

use Aghori\commandAPI\CommandAPI;
use Aghori\commandAPI\command\ParameterString as STR;

use Aghori\auth\manager\AuthProviderManager;
use Aghori\auth\handler\AuthEventHandler;
use Aghori\auth\command\{AuthRegisterCommand, AuthLoginCommand, AuthAutoLoginCommand, AuthChangePasswordCommand};

use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;
use pocketmine\Player;

final class AuthMain extends PluginBase {
    
    private Config $config;
    
    private AuthProviderManager $providerManager;
    private AuthEventHandler $eventHandler;
    
    private static array $login = [];
    private static array $reg = [];
    
    public function onEnable() : void {
    	$this->loadConfig();
        $this->loadProviderManager();
        $this->loadEventHandler();
        $this->registerCommands();
    }
    
    private function loadConfig() : void {
    	$file = $this->getDataFolder() . 'config.yml';
    	$this->config = new Config($file);
    }
    
    private function loadProviderManager() : void {
    	$this->providerManager = new AuthProviderManager($this);
    }
    
    private function loadEventHandler() : void {
    	$eventHandler = new AuthEventHandler($this);
        $this->getServer()->getPluginManager()->registerEvents($eventHandler, $this);
        $this->eventHandler = $eventHandler;
    }
    
    private function registerCommands() : void {
        CommandAPI::register(new AuthRegisterCommand('register', ['reg', 'r'], null, 'Регистрация', new STR('password'), new STR('repeatPassword')));
        CommandAPI::register(new AuthLoginCommand('login', ['log', 'l'], null, 'Авторизация', new STR('password')));
        CommandAPI::register(new AuthAutoLoginCommand('autologin', ['autolog', 'al'], null, 'Настройка автоматичесской авторизации'));
        CommandAPI::register(new AuthChangePasswordCommand('changepassword', ['cpw'], null, 'Смена пароля', new STR('oldPassword'), new STR('newPassword'), new STR('repeatPassword')));
    }
    
    public function getSetting(string $settingKey) : ?int {
    	$config = $this->config;
        return ($config->exists($settingKey, false)) ? $config->get($settingKey) : null;
    }
    
    public static function setLogin(string $playerName, bool $login) : void {
    	self::$login[$playerName] = $login;
    }
    
    public static function isLogin(string $playerName) : bool {
    	return self::$login[$playerName];
    }
    
    public static function setReg(string $playerName, bool $reg) : void {
    	self::$reg[$playerName] = $reg;
    }
    
    public static function isReg(string $playerName) : bool {
    	return self::$reg[$playerName];
    }
    
    public static function getPlayerAutoLoginHash(Player $player) : string {
	    $ip = explode('.', $player->getAddress());
		return crypt(
             $player->getName() . $player->getDeviceOS() . $player->getDeviceModel() . $player->getSkinId() . $player->getSkinData() . $player->getClientId(),
             $ip[0] . $ip[1]
        );
	}
    
    public static function isValidPassword(string $password) : bool {
    	return Player::isValidUserName($password);
    }
}

?>