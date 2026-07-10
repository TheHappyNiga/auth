<?php

namespace Aghori\auth\provider;

use Aghori\auth\provider\AuthProvider;

use SQLite3;

class AuthProviderSQLite3 implements AuthProvider {
	
	private SQLite3 $dataBase;
	
	public function __construct(string $dataFolder) {
		$file = $dataFolder . 'authData.sqlite3';
		$this->dataBase = new SQLite3($file);
		$this->loadTable();
	}
	
	private function loadTable() : void {
		$sql = "CREATE TABLE IF NOT EXISTS players (
		    name CHAR (16),
		    password CHAR (16),
		    autoLogin BOOLEAN,
		    autoLoginHash CHAR (13)
		)";
		$this->dataBase->exec($sql);
	}
	
	public function isReg(string $accountName) : bool {
		$sql = "SELECT name FROM players WHERE name = '$accountName'";
		$result = $this->dataBase->querySingle($sql, false);
		return ($result != null) ? true : false;
	}
	
	public function reg(string $accountName, string $password) : void {
		$sql = "INSERT INTO players (name, password, autoLogin, autoLoginHash) VALUES ('$accountName', '$password', false, null)";
		$this->dataBase->exec($sql);
	}
	
	public function setPassword(string $accountName, string $password) : void {
		$sql = "UPDATE players SET password = '$password' WHERE name = '$accountName'";
		$this->dataBase->exec($sql);
	}
	
	public function setAutoLogin(string $accountName, bool $autoLogin) : void {
		$sql = "UPDATE players SET autoLogin = '$autoLogin' WHERE name = '$accountName'";
		$this->dataBase->exec($sql);
	}
	
	public function setAutoLoginHash(string $accountName, string $autoLoginHash) : void {
		$sql = "UPDATE players SET autoLoginHash = '$autoLoginHash' WHERE name = '$accountName'";
		$this->dataBase->exec($sql);
	}
	
	public function getPassword(string $accountName) : string {
		$sql = "SELECT password FROM players WHERE name = '$accountName'";
		$result = $this->dataBase->querySingle($sql, false);
		return ($result != null) ? $result : '';
	}

	public function isAutoLogin(string $accountName) : bool {
		$sql = "SELECT autoLogin FROM players WHERE name = '$accountName'";
		$result = $this->dataBase->querySingle($sql, false);
		return ($result != null) ? true : false;
	}
	
	public function getAutoLoginHash(string $accountName) : string {
		$sql = "SELECT autoLoginHash FROM players WHERE name = '$accountName'";
		$result = $this->dataBase->querySingle($sql, false);
		return ($result != null) ? $result : '';
	}
}

?>