<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Productos_model extends CI_Model {

  // Obtiene todos los productos registardos
  public function get_products(){
    $query = $this->db->get('products');
    return $query->result_array();
  }

  public function get_products_page($limit, $offset){
    $query = $this->db->get('products', $limit, $offset);
    return $query->result_array();
}
  //Funcion para la paginacion, donde nos permite contar cuantos registros tiene la tabla en productos
  public function get_total_products(){
    return $this->db->count_all('products');
  }

  // Obtiene solo los productos que estan disponibles
  public function get_menu(){
    $this->db->where('visible', 'si');
    $query = $this->db->get('products');
    return $query->result_array();
  }

  public function save_update_product($id){
    $this->load->helper('url');
    $data = array(
      $name ='name' => $this->input->post('name'),
      'number' => $this->input->post('number'),
      'descripcion' => $this->input->post('description'),
      'visible' => 'si',);
    if ($id) {
      $this->db->where('name', $this->input->post('name'));
      $this->db->where('id !=', $id);
      $query = $this->db->get('products');
        if($query->num_rows() == 0){
          return $this->db->update('products', $data, array('id' => $id));
        }else{
          return false;
        }
    }
    $query = $this->db->get_where('products', array('name' => $this->input->post('name')));
    if($query->num_rows() == 0){
      $this->db->insert('products', $data);
      return true;
    }else{
      return false;
    }
  }

  public function get_product($id){
    $query = $this->db->get_where('products', array('id' => $id));
    return $query->row_array();
  }

  public function save_update_visible($id, $visible = 'sí'){
    $data = array(
      'visible' => $visible,
    );
    return $this->db->update('products', $data, array('id' => $id));
  }

  public function save_delete_products($id){
    $this->db->where('id', $id);
    $this->db->delete('products');
  }

  public function save_update_price($id){

    $data = array(
        'number' => $this->input->post('number'),
        'descripcion' => $this->input->post('description'));
    return $this->db->update('products', $data, array('id' => $id));
}

}

/* End of file Productos_model.php */
/* Location: ./application/models/Productos_model.php */