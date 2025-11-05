
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang_model extends CI_Model
{
    private $table = 'barang';

    //validasi form, method ini akan mengembailkan data berupa rules validasi form       
    public function rules()
    {
        return [
            [
                'field' => 'nama',  //samakan dengan atribute name pada tags input
                'label' => 'Nama',  // label yang kan ditampilkan pada pesan error
                'rules' => 'trim|required' //rules validasi
            ],
            [
                'field' => 'qty',
                'label' => 'Qty',
                'rules' => 'trim|required'
            ],
            [   
                'field' => 'tanggal_masuk',
                'label' => 'Tanggal_masuk',
                'rules' => 'trim|required'
            ],
            [
                'field' => 'id_supplier',
                'label' => 'Id_supplier',
                'rules' => 'trim|required'
            ]
        ];
    }

    //menampilkan data Barang berdasarkan id 
    public function getById($id)
    {
        return $this->db->get_where($this->table, ["id" => $id])->row();
        //query diatas seperti halnya query pada mysql 
        //select * from Barang where id='$id'
    }

    //menampilkan semua data Barang
    public function getAll()
    {
        $this->db->from($this->table);
        $this->db->order_by("id", "desc");
        $query = $this->db->get();
        return $query->result();
        //fungsi diatas seperti halnya query 
        //select * from Barang order by id desc
    }

    //menyimpan data Barang
    public function save()
    {
        $data = array(
            "nama" => $this->input->post('nama'),
            "qty" => $this->input->post('qty'),
            "tanggal_masuk" => $this->input->post('tanggal_masuk'),
            "id_supplier" => $this->input->post('id_supplier')
        );
        return $this->db->insert($this->table, $data);
    }

    //edit data Barang
    public function update()
    {
        $data = array(
            "nama" => $this->input->post('nama'),
            "qty" => $this->input->post('qty'),
            "tanggal_masuk" => $this->input->post('tanggal_masuk'),
            "id_supplier" => $this->input->post('id_supplier')
        );
        return $this->db->update($this->table, $data, array('id' => $this->input->post('id')));
    }

    //hapus data Barang
    public function delete($id)
    {
        return $this->db->delete($this->table, array("id" => $id));
    }
}