<?php
class CONN extends PDO{
	private $host = 'localhost';
	private $user = 'bluenix1981';
	private $password = 'bn!(tpms0611@';
	private $dbname = "bluenix1981";
	private $options = array(
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
	);

	function __construct() {
		parent::__construct("mysql:host=$this->host;dbname=$this->dbname;charset=utf8", $this->user, $this->password , $this->options);
	}
}
?>