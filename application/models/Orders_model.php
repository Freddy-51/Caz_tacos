<?php 

class Orders_model extends CI_Model {

    public function __construct()
    {
        $this->load->database();
    }

    public function get_orders()
    {
        $query = $this->db->get('tacos');

        return $query->result_array();
    }

    public function getOrders()
    {
        $query = $this->db->get('tacos');

        return $query->result_array();
    }

    public function get_products()
    {
        $query = $this->db->get('products');

        return $query->result_array();
    }
    
    public function save_order()
    {
        $this->load->helper('url');

        $data = array(

                'name' => $this->input->post('name'),

                'product' => $this->input->post('product'),

                'number' => $this->input->post('number'),

                'description' => $this->input->post('description'),

/*                'consome' => $this->input->post('consome'),*/

                'paid_out' => $this->input->post('paid'),

                'fecha_registro' => strval(date('Y-m-d H:i:s', time())),

        );
        return $this->db->insert('tacos', $data);
    }

    public function save_product()
    {
        $this->load->helper('url');

        $data = array(

                'name' => $this->input->post('name_'),

                'number' => $this->input->post('number'),

                'descripcion' => $this->input->post('description'),

                'visible' => 'si',

        );
        return $this->db->insert('products', $data);
    }

    public function update_order($id)
    
    {
    
        $query = $this->db->get_where('tacos', array('id' => $id));

        return $query->result_array();
    
    }

    public function update_product($id)
    {
        $query = $this->db->get_where('products', array('id' => $id));

        return $query->result_array();
    }

    public function update_visible($id)
    {
        $query = $this->db->get_where('products', array('id' => $id));

        return $query->result_array();
    }

    public function save_update($id)
    
    {
    
        $this->load->helper('url');
        
        $data = array(

                'name' => $this->input->post('name_update'),

                'product' => $this->input->post('product_update'),  

                'number' => $this->input->post('number_update'),

                'description' => $this->input->post('description_update'),

/*                'consome' => $this->input->post('consome_update'),*/

                'paid_out' => $this->input->post('paid_update'),

                'fecha_registro' => date('Y-m-d H:i:s', time()),

        );

        return $this->db->update('tacos', $data, array('id' => $id));
    } 

    public function save_update_product($id)
    {
        $this->load->helper('url');

        $data = array(

                'name' => $this->input->post('name_precio'),

                'number' => $this->input->post('number_precio'),

                'descripcion' => $this->input->post('description_precio'),

                'visible' => 'si',

        );
        return $this->db->update('products', $data, array('id' => $id));
    }

    public function save_update_visible($id)
    {
        $visible = 'no';
        $data = array(
            'visible' => $visible,
        );
        return $this->db->update('products', $data, array('id' => $id));
    }

    public function delete_order($id)
    {
       return $this->db->delete('tacos', array('id' => $id));
    }
/*
    public function delete_product($id)
    {
        return $this->db->delete('products', array('id' => $id));
    }
*/
    public function delete_all()
    {
        return $this->db->truncate('tacos');
    }
/*
    public function delete_all_products()
    {
        return $this->db->truncate('products');
    }
*/  
}