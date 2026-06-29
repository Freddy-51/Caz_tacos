<?php

class Rol_model extends CI_Model {

    public function __construct(){
        $this->load->database();
    }
    //Funcion para la paginacion, donde nos permite contar cuantos registros tiene la tabla en productos
    public function get_total_roles(){
        return $this->db->count_all('rol');
    }
    public function get_roles(){
        $query = $this->db->get('rol');
        return $query->result_array();
    }

    public function get_roles_page($limit, $offset){
        $query = $this->db->get('rol', $limit, $offset);
        return $query->result_array();
    }

    public function save_rol(){
        $data = array(
            'name' => $this->input->post('name'),
            'fecha' => $this->proximo_viernes()
        );
        return $this->db->insert('rol', $data);
    }

    public function update_rol($id){
        $query = $this->db->get_where('rol',array('id' => $id));
        return $query->result_array();
    }

    public function save_update_rol($id){
        $this->load->helper('url');
        $data = array(
            'name' => $this->input->post('name'),
            'fecha' => $this->input->post('fecha'),
        );
        return $this->db->update('rol', $data, array('id' => $id));
    }

    public function delete_rol($id){
       return $this->db->delete('rol', array('id' => $id));
    }

    public function proximo_viernes(){
        $fe = $this->db->select('max(fecha) as fecha')->get('rol');
        if(!is_null($fe->row()->fecha)){
            return date("Y-m-d", strtotime($fe -> row()->fecha. '+ 7 days'));
        }
        return date("Y-m-d", strtotime('next friday'));
    }
}
