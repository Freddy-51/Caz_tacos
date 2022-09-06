<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        $this->load->model('orders_model');
        $this->load->helper('url_helper');
		$this->load->helper('form');
		$this->load->library('form_validation');
		$this->load->model('rol_model');
		
    }

	public function index()
	{
		$data=[];
		$data['order'] = $this->orders_model->get_orders();
		$prod = $this->orders_model->get_products();
		foreach ($prod as $p) {
			$data['prod'][$p['id']] = $p;
		}

		$this->load->view('templates/header');
		$this->load->view('order_form',$data);
		$this->load->view('orders_view',$data);
		$this->load->view('templates/footer',$data);
	}


	public function tacos()
	{
		$data['order'] = $this->orders_model->get_orders();
		// 	echo "<pre>";
		// print_r ($data['order']);//
		// echo "</pre>";
		$data['titulo'] = "Resumen de pedido";
		$prod = $this->orders_model->get_products();
		foreach ($prod as $p) {
			$data['prod'][$p['id']] = $p;
		}
		$this->load->view('templates/header');
		$this->load->view('orders_view', $data);
		$this->load->view('templates/footer');
	}

	public function product()
	{
		$data['order'] = $this->orders_model->get_products();
		$this->load->view('templates/header');
		$this->load->view('product_form',$data);
		$this->load->view('templates/footer');
	}

	public function rol() 
	{
		$data['re'] = $this->rol_model->get_roles();
		$this->load->view('templates/header');
		$this->load->view('rol_form',$data);
		$this->load->view('templates/footer');
	}


	public function add_product()
	{
		$this->form_validation->set_rules('name', 'name', 'required');

		if($this->form_validation->run() === FALSE){
			echo "salio algo mal";
		}
		else
		{
			$this->orders_model->save_product();
			redirect();
		}
	}

	public function add_rol()
	{
		$this->form_validation->set_rules('name', 'name', 'required');

		if($this->form_validation->run() === FALSE){
			echo "salio algo mal";
		}
		else
		{
			$this->rol_model->save_rol();
			redirect('welcome/rol');
		}
	}

	public function test()
	{
		var_dump($this->rol_model->ultimo_viernes());
		
	}

	public function create()
	{ 
		
		$this->form_validation->set_rules('name', 'name', 'required');
	
		if ($this->form_validation->run() === FALSE){
			echo "si hay error";
		}
		else
		{
			$this->orders_model->save_order();
			$data['order'] = $this->orders_model->get_orders();
			redirect();
		}
        
	}

	public function update($id)
	{
	/*		echo "<pre>";
		print_r ('entre');
		echo "</pre>";
*/
		$data['order']= $this->orders_model->update_order($id);
		$data['prod'] = $this->orders_model->get_products();

		$this->load->view('templates/header');
		$this->load->view('edit_order', $data);
		$this->load->view('templates/footer');
	}

	public function updateProd($id)
	{
		$data['order']= $this->orders_model->update_product($id);
		$this->load->view('templates/header');
		$this->load->view('edit_products', $data);
		$this->load->view('templates/footer');
	}

	public function updateRo($id){
		$data['re'] = $this->rol_model->update_rol($id);
		$this->load->view('templates/header');
		$this->load->view('edit_rol', $data);
		$this->load->view('templates/footer');
	}

	public function updateVisible($id) 
	{
		$this->orders_model->save_update_visible($id);
		redirect();
	}

	public function save_update($id)
	{ 
        $this->orders_model->save_update($id);
		$data['order'] = $this->orders_model->get_orders();
		redirect('welcome');
	}

	public function save_product($id)
	{
		$this->orders_model->save_update_product($id);
		redirect('welcome/product');
	}

	public function save_rol($id)
	{
		$this->rol_model->save_update_rol($id);
		redirect('welcome/rol');
	}


	public function delete_order($id)
	{
		$this->orders_model->delete_order($id);
		$data['order'] = $this->orders_model->get_orders();
        redirect('welcome');
	}

	public function delete_rol($id)
	{
		$this->rol_model->delete_rol($id);
		$data['re'] = $this->rol_model->get_roles();
        redirect('welcome/rol');
	}
/*
	public function delete_product($id)
	{
		$this->orders_model->delete_product($id);
		$data['prod'] = $this->orders_model->get_products();
		redirect('welcome/product');
	}
*/
	public function delete_all()
	{
		$this->orders_model->delete_all();
        redirect('welcome');
	}
/*
	public function delete_all_products()
	{
		$this->orders_model->delete_all_products();
        redirect('welcome/product');
	}
*/

}
