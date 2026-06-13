<?php
/**
 * Singleton Pattern
 *
 * @author Phia
 * @version 1.0
 * @created 24-Jul-2013 9:35:55 AM
 */
class MySqlPdoHandler{
	private static $_singleton;
	private $_username;
	private $_password;
	private $_connection;

	/**
	 * Return: Void
	 */
	private function __construct() {}

	/**
	 * Return: Void
	 */
	public function __destruct() {
		$this->_connection = null;	//Close connection. Destroy the object.
	}

	/**
	 * Return: Instance
	 */
	public static function getInstance() {
		if(!self::$_singleton)
			self::$_singleton = new MySqlPdoHandler();
		return self::$_singleton;
	}

	/**
	 * Return: Void
	 */
	//cambia en caso de que cambie en servidor
	public function connect($dbname, $host="localhost") {
		$this->_username = 'root';
		$this->_password = 'Day@73!mX';

		//MySQL with PDO_MYSQL
		try{
			$this->_connection = null;	//Close connection. Destroy the object.
			$this->_connection = new PDO("mysql:host=$host;dbname=$dbname", $this->_username, $this->_password);
			$this->_connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$this->_connection->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
		}catch(PDOException $e) {
			//echo $e->getMessage();
			die("Database connection could not be established!<br/>");
		}
	}

	/**
	 * Return: 2D Array
	 */
	public function select($query, $params=NULL) {
		$records=array();
		//Make sure query contains the word "select" and connection is valid
		if(stristr($query,"select") && !empty($this->_connection)) {
			try{
				$stmt = $this->_connection->prepare($query);
				$stmt->execute($params);
				$i=0;
				while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
					$records[$i++] = $row;	//Put row into array
				}
				$stmt->closeCursor();	//Release database resources before issuing next call
			}catch(Exception $e) {
				echo 'Excepción capturada: ',  $e->getMessage(), "\n";
				throw new Exception("Error Processing Error Database", 1);
			}
		}
		return $records;
	}

	/**
	 * Return: Bool
	 */
	public function update($query, $params) {
		$records=array();
		//Make sure query contains the word "update", connection is valid, and params is valid
		if(stristr($query,"update") && !empty($this->_connection) && !empty($params)) {
			try{
				$stmt = $this->_connection->prepare($query);
				$status=$stmt->execute($params);
				//$rowsAffected = $stmt->rowCount();
				$stmt->closeCursor();	//Release database resources before issuing next call
				if($status)
					return true;
			}catch(Exception $e) {
				echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			}
		}
		return false;
	}

	/**
	 * Return: Primary key or true
	 */
	public function insert($query, $params) {
		$records=array();
		$pk=0;
		//Make sure query contains the word "insert", connection is valid, and params is valid
		if(stristr($query,"insert") && !empty($this->_connection) && !empty($params)) {
			try{
				$stmt = $this->_connection->prepare($query);
				$status=$stmt->execute($params);
				$pk=$this->_connection->lastInsertId();
				$stmt->closeCursor();	//Release database resources before issuing next call
				if(is_numeric($pk) && $pk>0)
					return $pk;
				//If table doesn't have pk and insert is successful, return true
				elseif($status)
					return true;
			}catch(Exception $e) {
				echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			}
		}
		return $pk;
	}

	/**
	 * Return: Bool
	 */
	public function delete($query, $params) {
		$records=array();
		//Make sure query contains the word "delete", connection is valid, and params is valid
		if(stristr($query,"delete") && !empty($this->_connection) && !empty($params)) {
			try{
				$stmt = $this->_connection->prepare($query);
				$status=$stmt->execute($params);
				$stmt->closeCursor();	//Release database resources before issuing next call
				if($status)
					return true;
			}catch(Exception $e) {
				echo 'Excepción capturada: ',  $e->getMessage(), "\n";
			}
		}
		return false;
	}

	/**
	 * NOTE: This function allows for flexibility. Only use this function, if you know what you are doing.
	 * Return: Bool or 2D array
	 */
	public function QUERY($query, $params=NULL) {
		$records=array();
		//Make sure connection is valid
		if(!empty($query) && !empty($this->_connection)) {
			try{
				$stmt = $this->_connection->prepare($query);
				$status=$stmt->execute($params);
				$stmt->closeCursor();	//Release database resources before issuing next call
				if($status)
					return true;
			}catch(Exception $e) {
				
			}
		}else{
			return false;
		}
	}

}
?>
