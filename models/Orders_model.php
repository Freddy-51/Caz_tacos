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



    public function save_order()

    {

        $this->load->helper('url');



        $data = array(

                'name' => $this->input->post('name'),

                'number' => $this->input->post('number'),

                'description' => $this->input->post('description'),

                'consome' => $this->input->post('consome'),

                'paid_out' => $this->input->post('paid'),

        );



        return $this->db->insert('tacos', $data);

    }



    public function update_order($id)

    {

        $query = $this->db->get_where('tacos', array('id' => $id));

        return $query->result_array();

    }



    public function save_update($id)

    {

        $this->load->helper('url');



        $data = array(

                'name' => $this->input->post('name'),

                'number' => $this->input->post('number'),

                'description' => $this->input->post('description'),

                'consome' => $this->input->post('consome'),

                'paid_out' => $this->input->post('paid'),

        );



        return $this->db->update('tacos', $data, array('id' => $id));



    }

    

    public function delete_order($id)

    {

       return $this->db->delete('tacos', array('id' => $id));

    }

  public function delete_all()
    {
        return $this->db->truncate('tacos');
    }

}