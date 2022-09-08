<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Productos extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('productos_model', 'pro_md');
	}

	public function index(){
		$data['productos'] = $this->pro_md->get_products();
		$this->load->view('templates/header');
		$this->load->view('product_form',$data);
		$this->load->view('templates/footer');
	}

	public function save_producto($id = 0){
		$this->pro_md->save_update_product($id);
		redirect('productos');
	}

	public function update_product($id){
		$data['producto']= $this->pro_md->get_product($id);
		$this->load->view('templates/header');
		$this->load->view('edit_products', $data);
		$this->load->view('templates/footer');
	}

	public function update_visible($id, $visible){
		$this->pro_md->save_update_visible($id, $visible);
		redirect('productos');
	}

}

/* End of file Productos.php */
/* Location: ./application/controllers/Productos.php */


/* End of file Productos.php */
/* Location: ./application/controllers/Productos.php */