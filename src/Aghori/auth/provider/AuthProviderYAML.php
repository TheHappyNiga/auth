<?php

namespace Aghori\auth\provider;

use Aghori\auth\provider\AuthProvider;

use pocketmine\utils\Config;

class AuthProviderYAML implements AuthProvider {
	
	private Config $dataBase;
	
	public function __construct(string $dataFolder) {
		$file = $dataFolder . 'authData.yml';
		$this->dataBase = new Config($file);
	}
	
	public function isReg(string $accountName) : bool {
		return $this->dataBase->exists($accountName, false);
	}
	
	public function reg(string $accountName, string $password) : void {
		$dataBase = $this->dataBase;
		$dataBase->set($accountName, ['password' => $password, 'autoLogin' => false, 'autoLoginHash' => null]);
		$dataBase->save();
	}
	
	public function setPassword(string $accountName, string $password) : void {
		$datolaBase = $this->dataBase;
		$dataBase->setNested($accountName . '.password', $password);
		$dataBase->save();
	}
	
	public function setAutoLogin(string $accountName, bool $autoLogin) : void {
		$dataBase = $this->dataBase;
		$dataBase->setNested($accountName . '.autoLogin', $autoLogin);
		$dataBase->save();
	}
	
	public function setAutoLoginHash(string $accountName, string $autoLoginHash) : void {
		$dataBase = $this->dataBase;
		$dataBase->setNested($accountName . '.autoLoginHash', $autoLoginHash);
		$dataBase->save();
	}
	
	public function getPassword(string $accountName) : string {
		return $this->dataBase->getNested($accountName . '.password');
	}

	public function isAutoLogin(string $accountName) : bool {
		return $this->dataBase->getNested($accountName . '.autoLogin');
	}
	
	public function getAutoLoginHash(string $accountName) : string {
		return $this->dataBase->getNested($accountName . '.autoLoginHash');
	}
}

?>