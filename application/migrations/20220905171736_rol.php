<?php
defined("BASEPATH") OR exit("No direct script access allowed");
class Migration_Rol extends MY_Migration {

	public function __construct(){
		$this->load->dbforge();
		$this->load->database();
	}

	public function up() {
		$this->dbforge
		->add_field("id INT(11) NOT NULL AUTO_INCREMENT primary key")
		->add_field("name varchar(50) NOT NULL DEFAULT ''")
		->add_field("fecha date NOT NULL")
		->create_table('rol', TRUE, [
			'engine' => 'InnoDB',
			'charset' => 'utf8mb4',
			'collate' => 'utf8mb4_general_ci'
		]);
		$this->avisar("migrando tabla de rol");
	}

	public function down() {
		//aqui lo que vas a eliminar
	}
}

/* End of file '.20220905171736_rol.php.' */
/* Location: ./application/migrations/'.20220905171736_rol.php.' */