<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Dompdf\Dompdf;

class Welcome extends CI_Controller {

	public function __construct(){
      parent::__construct();
			$this->load->model('orders_model');
			$this->load->helper('url_helper');
			$this->load->helper('form');
			$this->load->library('form_validation');
			$this->load->model('rol_model');
			$this->load->model('productos_model', 'pro_md');
		  $this->load->library('pagination');
		
    }

	public function index(){
		$data=[];
		$data['order'] = $this->orders_model->get_orders();
		$data['prod'] = $this->orders_model->get_products();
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

	public function product(){
		$data['order'] = $this->orders_model->get_products();
		$this->load->view('templates/header');
		$this->load->view('product_form',$data);
		$this->load->view('templates/footer');
	}

	public function cambiar_mostrar_rol($cantidad){
			$this->session->set_userdata('mostrar_roles', $cantidad);
			redirect('welcome/rol');
	}

	public function rol(){
		$config['base_url'] = site_url('welcome/rol');
        $config['total_rows'] = $this->rol_model->get_total_roles();
        $mostrar = $this->session->userdata('mostrar_roles');
				if(!$mostrar){
						$mostrar = 5;
				}

				$config['per_page'] = $mostrar;
        $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
        
        //para darle mejro estilo a la paginacion
        $config['full_tag_close'] = '</ul></nav>';

        $config['first_link'] = 'Primera';
        $config['last_link'] = 'Última';

        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';

        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';

        $config['next_link'] = '&raquo;';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';

        $config['prev_link'] = '&laquo;';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';

        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';

        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';

        $config['attributes'] = array('class' => 'page-link');
        $this->pagination->initialize($config);
        $offset = $this->uri->segment(3);
        if(!$offset){
            $offset = 0;
        }
        $data['re'] = $this->rol_model->get_roles_page($config['per_page'], $offset);
        $data['links'] = $this->pagination->create_links();
				$data['mostrar'] = $mostrar;
				
		$inicio = $offset + 1;
		$fin = $offset + $config['per_page'];

		if($fin > $config['total_rows']){
				$fin = $config['total_rows'];
		}

		if($config['total_rows'] == 0){
				$inicio = 0;
				$fin = 0;
		}

		$data['inicio'] = $inicio;
		$data['fin'] = $fin;
		$data['total'] = $config['total_rows'];
		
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

        echo "Salió algo mal";

    }else{

        if($this->rol_model->save_rol()){
             $this->session->set_flashdata('toast', 'Usuario registrado correctamente');
             $this->session->set_flashdata('toast_icon', 'success');
            redirect('welcome/rol');

        }

    }
}

	public function test()
	{
		var_dump($this->rol_model->ultimo_viernes());
		
	}

	
	public function create(){ 
		
		$this->form_validation->set_rules('name', 'name', 'required');
	
		if ($this->form_validation->run() === FALSE){
			echo "si hay error";
		}
		else
		{
    $this->orders_model->save_order();

    $this->session->set_flashdata('toast','Pedido registrado correctamente');
		$this->session->set_flashdata('toast_icon', 'success');

    redirect('welcome');
	}
        
	}

	
	public function update($id){

		$data['order']= $this->orders_model->update_order($id);
		$data['prod'] = $this->orders_model->get_products();

		$this->load->view('templates/header');
		$this->load->view('edit_order', $data);
		$this->load->view('templates/footer');
	}

	public function updateRo($id){
		$data['re'] = $this->rol_model->update_rol($id);
		$this->load->view('templates/header');
		$this->load->view('edit_rol', $data);
		$this->load->view('templates/footer');

	}



public function save_update($id){
    if($this->orders_model->save_update($id)){

        $this->session->set_flashdata('toast', 'Orden actualizada correctamente');
        $this->session->set_flashdata('toast_icon', 'success');
    }else{
        $this->session->set_flashdata('toast', 'No se pudo actualizar la orden');
        $this->session->set_flashdata('toast_icon', 'error');

    }

    redirect('welcome');
}

	

	public function save_rol($id){

		if($this->rol_model->save_update_rol($id)){
             $this->session->set_flashdata('toast', 'Usuario actualizado correctamente');
             $this->session->set_flashdata('toast_icon', 'success');
            redirect('welcome/rol');

        }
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
    redirect('welcome/rol');
	}

	public function delete_all()
	{
		$this->orders_model->delete_all();
        redirect('welcome');
	}

	public function descargar_ordenes(){
			$data['ordenes'] = $this->orders_model->get_orders();
			$data['productos'] = $this->pro_md->get_products();

			$html = $this->load->view('ordenes_pdf', $data, true);

			$dompdf = new Dompdf();

			$dompdf->loadHtml($html);
			$dompdf->setPaper('A4','landscape');
			$dompdf->render();

			$dompdf->stream("Ordenes.pdf", array(
					"Attachment" => true
			));
	}

	public function descargar_rol(){
			$data['re'] = $this->rol_model->get_roles();

			$html = $this->load->view('rol_pdf', $data, true);

			$dompdf = new Dompdf();

			$dompdf->loadHtml($html);
			$dompdf->setPaper('A4','portrait');
			$dompdf->render();

			$dompdf->stream("Rol.pdf", array(
					"Attachment" => true
			));
	}

}


