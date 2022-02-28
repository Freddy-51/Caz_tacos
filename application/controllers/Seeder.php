<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Seeder extends CI_Controller {
	/**
	 * [$ignoreStartString ingnora las filas que inicien
	 * con una cadena en lugar de un numero o los valores en cero]
	 * @var [type]
	 */
	private $ignoreStartString ;

	public function index(){
		$this->load->library('table');
		$data = array(
      array('Name', 'Link', 'Desc'),
      array('productos', anchor('Seeder/productos', 'productos', 'target="_blank"')),
		);

		$this->ignoreStartString = TRUE;
		echo $this->table->generate($data);
	}


	public function productos(){
		$tableName = 'products';
		$newProductos = [
			'id' => 1, 
			'name' => 'tacos',
			'number' => 13,
			'descripcion' => "Principal antojo mexicano",
			'visible' => 'si'
		];
		
		$this->db->insert('products', $newProductos);
	}


	private function readAndInsert($tableName, $relColsFields, ...$pathCsv){
		$this->db->query('TRUNCATE TABLE '.$tableName);
		foreach ($pathCsv as $pathFile) {
			echo "###leyendo archivo".$pathFile."### <br> \n";
			if (($gestor = fopen($pathFile, "r")) === FALSE) {
				return;
			}
			$fila = 0;
			$insert = [];
			$limit = sizeof($relColsFields);
			while (($datos = fgetcsv($gestor,",")) !== FALSE) {
				if ($this->ignoreStartString && intval($datos[0]) == 0) {
					continue;
				}
				$row = [];

				foreach ($relColsFields as $indexData => $dbField) {
					$row[$dbField] = $datos[$indexData];
				}

				$insert [] = $row;
				$fila ++;

				if ($fila == 1000) {
					$this->agregar($insert, $tableName);
					$insert = [];
					$fila = 0;
				}
			}
			$this->agregar($insert, $tableName);
			fclose($gestor);
		}
	}

	private function readAndUpdate($tableName, $relColsFields,$colIndex ,  ...$pathCsv){
		foreach ($pathCsv as $pathFile) {
			echo "###leyendo archivo".$pathFile."### <br> \n";
			if (($gestor = fopen($pathFile, "r")) === FALSE) {
				return;
			}
			$fila = 0;
			$arrSet = [];
			$limit = sizeof($relColsFields);
			while (($datos = fgetcsv($gestor,",")) !== FALSE) {
				if ($this->ignoreStartString && intval($datos[0]) == 0) {
					continue;
				}
				$row = [];

				foreach ($relColsFields as $indexData => $dbField) {
					$row[$dbField] = $datos[$indexData];
				}

				$arrSet [] = $row;
				$fila ++;

				if ($fila == 1000) {
					$this->__actualizar($tableName, $arrSet, $colIndex);
					$arrSet = [];
					$fila = 0;
				}
			}
			if ($arrSet) {
				$this->__actualizar($tableName, $arrSet, $colIndex);
			}
			echo "Terminado <br> \n";
			fclose($gestor);
		}
	}

	private function __actualizar($tableName, $arrSet, $colIndex){
		$this->db->update_batch($tableName, $arrSet, $colIndex);
		echo "<pre>";
		print_r (end($arrSet));
		echo "</pre>";
	}



}

/* End of file Seeder.php */
/* Location: ./application/controllers/Seeder.php */ ?>
