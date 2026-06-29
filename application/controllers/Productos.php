<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Dompdf\Dompdf;

class Productos extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('productos_model', 'pro_md');
        $this->load->library('pagination');
        $this->load->library('session');
	}

    public function cambiar_mostrar($cantidad){
        $this->session->set_userdata('mostrar_productos', $cantidad);
        redirect('productos');
    }

	public function index(){
        $config['base_url'] = site_url('productos/index');
        $config['total_rows'] = $this->pro_md->get_total_products();
        $mostrar = $this->session->userdata('mostrar_productos');
        if(!$mostrar){
            $mostrar = 5;
        }
        
        $config['per_page'] = $mostrar;
        
        $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
        //para darle mejro estilo a la paginac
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

        $data['productos'] = $this->pro_md->get_products_page($config['per_page'], $offset);
        $data['links'] = $this->pagination->create_links();
        $data['mostrar'] = $mostrar;

		$this->load->view('templates/header');
		$this->load->view('product_form',$data);
		$this->load->view('templates/footer');
	}

	public function save_producto($id = 0){
		if($this->pro_md->save_update_product($id)){
			$this->session->set_flashdata('toast_producto','Producto registrado correctamente');
			redirect('productos');
		}else{
			$this->session->set_flashdata('toast_producto_existente', 'Producto ya existente');
      $this->session->set_flashdata('toast_icon', 'warning');
    }
    redirect('productos');
	}

	public function update_product($id){
		$data['producto']= $this->pro_md->get_product($id);
		$this->load->view('templates/header');
		$this->load->view('edit_products', $data);
		$this->load->view('templates/footer');
	}

public function update_visible($id, $visible){
    if($this->pro_md->save_update_visible($id, $visible)){

        if($visible == 'si'){
            $this->session->set_flashdata('toast_visible', 'Producto habilitado correctamente',);
						$this->session->set_flashdata('toast_icon', 'info');
        }else{
            $this->session->set_flashdata('toast_visible','Producto deshabilitado correctamente');
						$this->session->set_flashdata('toast_icon', 'warning');
        }

    }else{
        $this->session->set_flashdata('toast_error', 'Ocurrió un error');
    }

    redirect('productos');
}

	public function delete_product($id){
		$this->pro_md->save_delete_products($id);
		redirect('productos');
	}

    public function save_price($id){

        if($this->pro_md->save_update_price($id)){

            $this->session->set_flashdata(
                'toast',
                'Precio actualizado correctamente'
            );

            $this->session->set_flashdata(
                'toast_icon',
                'success'
            );

        }else{

            $this->session->set_flashdata(
                'toast',
                'No se pudo actualizar el precio'
            );

            $this->session->set_flashdata(
                'toast_icon',
                'error'
            );

        }

        redirect('welcome');
    }


public function descargar_catalogo(){
    $data['productos'] = $this->pro_md->get_products();

    $html = $this->load->view('catalogo_pdf', $data, true);

    $dompdf = new Dompdf();

    $dompdf->loadHtml($html);

    $dompdf->setPaper('A4','portrait');

    $dompdf->render();

    $dompdf->stream("Catalago.pdf", array(
        "Attachment" => true
    ));
}

public function descargar_menu(){
    $data['productos'] = $this->pro_md->get_menu();
		$html = $this->load->view('menu_pdf', $data, true);

    $dompdf = new Dompdf();

    $dompdf->loadHtml($html);

    $dompdf->setPaper('A4','portrait');

    $dompdf->render();

    $dompdf->stream("Menu.pdf", array(
        "Attachment" => true
    ));
}
}

/* End of file Productos.php */
/* Location: ./application/controllers/Productos.php */


/* End of file Productos.php */
/* Location: ./application/controllers/Productos.php */