<?php
defined("BASEPATH") OR exit("No direct script access allowed");
class Migration_AddProductTacos extends MY_Migration {

	public function __construct(){
		$this->load->dbforge();
		$this->load->database();
	}

	public function up() {
		$this->addOrReplaceField('tacos', "product",[
			"type" => "VARCHAR(25)",
			"default" => '',
		]);
	}

	public function down() {
		//aqui lo que vas a eliminar
	}
}

/* End of file '.20220803113209_addProductTacos.php.' */
/* Location: ./application/migrations/'.20220803113209_addProductTacos.php.' */
