<?php

class Migrate extends CI_Controller
{
	private $nl;

	public function __construct(){
		parent::__construct();
		if ($this->input->is_cli_request()) {
			$this->nl = "\n";
		}else{
			$this->nl = '<br>';
		}

	}

	public function index(){
		$this->load->library('migration');

		if ($this->migration->latest() === FALSE)
		{
			show_error($this->migration->error_string());
		}else{

			if ($this->input->is_cli_request()) {
				echo "----------------------------- \n";
				echo "Listo, migración aplicada \n";
				echo "-----------------------------\n";
			}else{
				echo "<pre><h1>ultima migracion aplicada</h1>";
				echo "</pre>";
			}

		}
	}

	public function create(string $newMigrationName = null){
		echo "creando un migracion con el archivo $newMigrationName \n";
		if (is_null($newMigrationName) or strlen(trim($newMigrationName)) == 0) {
			echo "no ha indicado el nombre de la migracion \n ";
			echo "ejemplo \n";
			echo "==================================================\n";
			echo "php index migrate create add_blog \n";
			echo "==================================================\n";
			exit();
		}
		$newMigrationName = trim($newMigrationName);
		$this->load->helper('file');
		$pathMigration = APPPATH."migrations/";
		$migraciones = get_filenames($pathMigration);
		foreach ($migraciones as $filename) {
			$nameMigration = str_replace(".php","", $filename);
			$nameMigration = substr($nameMigration, 15,strlen($nameMigration));
			if ($nameMigration == $newMigrationName) {
				echo "Error: ya hay una migration con ese nombre\n";
				echo "$filename \n";
				exit();
			}
		}

		$nameFile = date('YmdHis')."_".$newMigrationName.".php";
		$content = '<?php'.PHP_EOL.
		'defined("BASEPATH") OR exit("No direct script access allowed");'.PHP_EOL.
		'class Migration_'.ucfirst($newMigrationName).' extends MY_Migration {'.PHP_EOL."\n".
		"\tpublic function __construct(){".PHP_EOL.
		"\t\t\$this->load->dbforge();".PHP_EOL.
		"\t\t\$this->load->database();".PHP_EOL.
		"\t}".PHP_EOL."\n".
		"\tpublic function up() {".PHP_EOL.
		"\t\t// aqui lo que vas a crear".PHP_EOL.
		"\t}".PHP_EOL."\n".
		"\tpublic function down() {".PHP_EOL.
		"\t\t//aqui lo que vas a eliminar".PHP_EOL.
		"\t}".PHP_EOL.
		"}".PHP_EOL."\n".
		"/* End of file '.$nameFile.' */".PHP_EOL.
		"/* Location: ./application/migrations/'.$nameFile.' */".PHP_EOL;
		write_file(APPPATH."migrations/{$nameFile}", $content);
		echo "Archivo creado con el nombre {$nameFile} \n";

		if (ENVIRONMENT == 'production') {
			exit();
		}

		try {
			shell_exec('subl ./application/migrations/'.$nameFile);
		} catch (Exception $e) {
			shell_exec('./application/migrations/'.$nameFile);
		}
	}

	public function run($version, $forzar = FALSE){
		$this->load->library('migration');
		if ($forzar) {
			$max = $this->getLastMigrate();
			if ($version < $max) {
				$this->db->update('migrations', ['version' => $version - 1]);
			}
			$this->run($version);
		}else{
			$this->migration->version($version);
		}
	}

	public function current(){
		$this->load->library('migration');
		$this->migration->current();
	}

	public function latest(){
		$this->load->library('migration');
		$this->migration->latest();
	}

	public function list(){
		$lastMigrate = $this->db->select('version')->get('migrations')->row();
		echo "last migrate was: ".$lastMigrate->version.$this->nl;
		$this->load->library('migration');
		$list = $this->migration->find_migrations();
		if ($this->input->is_cli_request()) {
			foreach ($list as $key => $value) {
				echo $key ."\t".str_replace(APPPATH, "",$value) .$this->nl;
			}
		}else{
			$this->load->library('table');
			$data =[['Version', 'file', 'run', 'forzar']];
			foreach ($list as $key => $value) {
				$data[] = [$key, str_replace(APPPATH, "",$value), anchor('Migrate/run/'.$key, $key, 'target="_blank"'),anchor('Migrate/run/'.$key.'/TRUE', $key, 'target="_blank"')];
			}
			echo $this->table->generate($data);
		}
	}

	public function getLastMigrate(){
		$lastMigrate = $this->db->select('version')->get('migrations')->row();
		return $lastMigrate->version;
	}

}
