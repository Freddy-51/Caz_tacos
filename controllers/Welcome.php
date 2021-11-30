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
    }

	public function index()
	{


		$this->load->view('templates/header');
		$this->load->view('order_form');
		$this->load->view('templates/footer');
	}

	public function tacos()
	{
		$data['order'] = $this->orders_model->get_orders();

		$this->load->view('templates/header');
		$this->load->view('orders_view', $data);
		$this->load->view('templates/footer');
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

	public function update($id){
		$data['order']= $this->orders_model->update_order($id);
		$this->load->view('templates/header');
		$this->load->view('edit_order', $data);
		$this->load->view('templates/footer');
	}

	public function save_update($id)
	{ 
            $this->orders_model->save_update($id);
			$data['order'] = $this->orders_model->get_orders();
			redirect('welcome/tacos');
	}


	public function delete_order($id)
	{
		$this->orders_model->delete_order($id);
		$data['order'] = $this->orders_model->get_orders();
        redirect('welcome/tacos');
	}

	public function delete_all()
	{
		$this->orders_model->delete_all();
        redirect('welcome/tacos');
	}
}

