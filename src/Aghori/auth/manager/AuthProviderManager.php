<?php

namespace Aghori\auth\manager;

use Aghori\auth\AuthMain;
use Aghori\auth\provider\{AuthProvider, AuthProviderYAML, AuthProviderSQLite3};

class AuthProviderManager {
	
	private AuthMain $plugin;
	
	private static AuthProvider $provider;
	
	public function __construct(AuthMain $plugin) {
		$this->plugin = $plugin;
		$this->loadProvider();
	}

	private function loadProvider() : void {
		$plugin = $this->plugin;
		
		$type = $plugin->getSetting('providerType');
		$dataFolder = $plugin->getDataFolder();
		
		if(!is_dir($dataFolder)){
			mkdir($dataFolder);
		}
		
		switch($type){
		    case 0:
		        self::$provider = new AuthProviderSQLite3($dataFolder);
		        break;
		
		    case 1:
		        self::$provider = new AuthProviderYAML($dataFolder);
		        break;
		  
		    default:
		        self::$provider = new AuthProviderYAML($dataFolder);
		        break;
		}
	}
	
	private static function getProvider() : AuthProvider {
		return self::$provider;
	}
	
	public static function isReg(string $accountName) : bool {
	    return self::$provider->isReg($accountName);
	}
		
	public static function reg(string $accountName, string $password) : void {
		self::$provider->reg($accountName, $password);
	}
	
	public static function setPassword(string $accountName, string $password) : void {
		self::$provider->setPassword($accountName, $password);
	}
	
	public static function setAutoLogin(string $accountName, bool $autoLogin) : void {
		self::$provider->setAutoLogin($accountName, $autoLogin);
	}
	
	public static function setAutoLoginHash(string $accountName, string $autoLoginHash) : void {
		self::$provider->setAutoLoginHash($accountName, $autoLoginHash);
	}
	
	public static function getPassword(string $accountName) : string {
		return self::$provider->getPassword($accountName);
	}
	
	public static function isAutoLogin(string $accountName) : bool {
		 return self::$provider->isAutoLogin($accountName);
	}
	
    public static function getAutoLoginHash(string $accountName) : string {
    	 return self::$provider->getAutoLoginHash($accountName);
    }
}

?>