<?php

namespace Aghori\auth\provider;

interface AuthProvider {
	
	public function isReg(string $accountName) : bool;
		
	public function reg(string $accountName, string $password) : void;
	
	public function setPassword(string $accountName, string $password) : void;
	
	public function setAutoLogin(string $accountName, bool $autoLogin) : void;
	
	public function setAutoLoginHash(string $accountName, string $autoLoginHash) : void;
	
	public function getPassword(string $accountName) : string;
	
	public function isAutoLogin(string $accountName) : bool;

    public function getAutoLoginHash(string $accountName) : string;
	
}

?>