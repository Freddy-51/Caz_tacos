<?php
defined("BASEPATH") OR exit("No direct script access allowed");
class Migration_Tacos extends MY_Migration {

	public function __construct(){
		$this->load->dbforge();
		$this->load->database();
	}

	public function up() {
		$this->dbforge
		->add_field("id INT(11) NOT NULL AUTO_INCREMENT primary key")
		->add_field("name varchar(50) NOT NULL DEFAULT ''")
		->add_field("product varchar(50) NOT NULL")
		->add_field("number int(11) NOT NULL")
		->add_field("description varchar(50) NOT NULL")
		->add_field("consome varchar(2) NOT NULL")
		->add_field("paid_out varchar(2) NOT NULL")
		->add_field("fecha_registro varchar(22) NOT NULL")
		->create_table('tacos', TRUE, [
			'engine' => 'InnoDB',
			'charset' => 'utf8mb4',
			'collate' => 'utf8mb4_general_ci'
		]);
		$this->avisar("migrando tabla de tacos");
	}

	public function down() {
		//aqui lo que vas a eliminar
	}
}

/* End of file '.20220228141536_tacos.php.' */
/* Location: ./application/migrations/'.20220228141536_tacos.php.' */
