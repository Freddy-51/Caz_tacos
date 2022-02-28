<?php
defined("BASEPATH") OR exit("No direct script access allowed");
class Migration_Productos extends MY_Migration {

	public function __construct(){
		$this->load->dbforge();
		$this->load->database();
	}

	public function up() {
		$this->dbforge
		->add_field("id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY ")
		->add_field("name varchar(50) NOT NULL DEFAULT ''")
		->add_field("number int(11) NOT NULL DEFAULT 0")
		->add_field("descripcion varchar(50)  DEFAULT ''")
		->add_field("visible varchar(2) NOT NULL DEFAULT ''")
		->create_table('products', TRUE, [
			'engine' => 'InnoDB',
			'charset' => 'utf8mb4',
			'collate' => 'utf8mb4_general_ci'
		]);
		$this->avisar("migrando tabla de productos");
	}

	public function down() {
		//aqui lo que vas a eliminar
	}
}

/* End of file '.20220228135024_productos.php.' */
/* Location: ./application/migrations/'.20220228135024_productos.php.' */
