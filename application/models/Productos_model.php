<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Productos_model extends CI_Model {

  public function get_products() {
    $query = $this->db->get('products');
    return $query->result_array();
  }

  public function save_update_product($id){
    $this->load->helper('url');
    $data = array(
      'name' => $this->input->post('name'),
      'number' => $this->input->post('number'),
      'descripcion' => $this->input->post('description'),
      'visible' => 'si',
    );
    if ($id) {
      return $this->db->update('products', $data, array('id' => $id));
    }
    $this->db->insert('products', $data);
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

}

/* End of file Productos_model.php */
/* Location: ./application/models/Productos_model.php */