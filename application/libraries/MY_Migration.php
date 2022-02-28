<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Migration extends CI_Migration
{

	protected $CI;
	public $nl;

	public function __construct($config = array()){
		parent::__construct($config);
	}

	public function addOrReplaceField($tblName = '', $fieldName = '', $fieldAttributes){
		$fieldName = trim($fieldName);
		if ($this->db->field_exists($fieldName, $tblName)) {
			$fieldAttributes['name'] = $fieldName;
			$this->dbforge->modify_column($tblName,[$fieldName => $fieldAttributes]);
			$this->avisar("Se ha modificado {$fieldName} en $tblName");
		}else{
			$this->dbforge->add_column($tblName,[$fieldName => $fieldAttributes]);
			$this->avisar("Se ha agregado {$fieldName} en $tblName");
		}
	}

	public function addForeignKey($tblName = '', $fieldName= '', $references = ''){
		if ($this->existIndex($tblName, $fieldName)) {
			return FALSE;
		}
		$this->db->query("ALTER TABLE {$tblName} ADD FOREIGN KEY({$fieldName})
			REFERENCES {$references} ON UPDATE CASCADE ON DELETE RESTRICT");
	}

	public function addIndexIfNotExist($tblName = '', ...$indices){
		foreach ($indices	 as $indice) {
			if ($this->existIndex($tblName, $indice)) {
				continue;
			}
			$this->db->query("ALTER TABLE {$tblName} ADD INDEX({$indice})");
		}
	}

	private function existIndex($tblName = '', $indexName = ''):bool{
		return
		$this->db->select(' count(*) as count')
		->from("information_schema.statistics")
		->where("table_name", $tblName)
		->where("index_name", $indexName)
			->where('table_schema = database()', NULL, FALSE)//curren database
			->get()
			->row()
			->count > 0;
	}

	public function avisar($mensaje = ''){
		if ($this->input->is_cli_request()) {
			$this->nl = "\n";
		}else{
			$this->nl = "<br>";
		}
		echo $mensaje.$this->nl;
	}




	function file_build_path(...$segments) {
		$path= ".".DIRECTORY_SEPARATOR.join(DIRECTORY_SEPARATOR, $segments);

		if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
			$path=str_replace("\\", "\\\\", $path);
		}
		return $path;
	}



}

/* End of file MY_Migration.php */
/* Location: ./application/libraries/MY_Migration.php */
