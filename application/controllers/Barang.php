<?php
    defined('BASEPATH') or exit('No direct script access allowed');

    class Barang extends CI_Controller
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->model("Barang_model"); //load model Barang_model
            $this->load->library('form_validation'); //load library form_validation
        }


        //method pertama yang akan di eksekusi
        public function index()
        {

            $data["title"] = "List Data Barang";
            //ambil fungsi getAll untuk menampilkan semua data Barang
            $data["data_Barang"] = $this->Barang_model->getAll();
            //load view header.php pada folder views/templates
            $this->load->view('templates/header', $data);
            $this->load->view('templates/menu');
            //load view index.php pada folder views/Barang
            $this->load->view('Barang/index', $data);
            $this->load->view('templates/footer');
        }

        //method add digunakan untuk menampilkan form tambah data Barang
        public function add()
        {
            $Barang = $this->Barang_model; //objek model
            $validation = $this->form_validation; //objek form validation
            $validation->set_rules($Barang->rules()); //menerapkan rules validasi pada Barang_model
            //kondisi jika semua kolom telah divalidasi, maka akan menjalankan method save pada Barang_model
            if ($validation->run()) {
                $Barang->save();
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Barang berhasil disimpan. 
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button></div>');
                redirect("Barang");
            }
            $data["title"] = "Tambah Data Barang";
            $this->load->view('templates/header', $data);
            $this->load->view('templates/menu');
            $this->load->view('Barang/add', $data);
            $this->load->view('templates/footer');
        }

        public function edit($id = null)
        {
            if (!isset($id)) redirect('Barang');

            $Barang = $this->Barang_model;
            $validation = $this->form_validation;
            $validation->set_rules($Barang->rules());

            if ($validation->run()) {
                $Barang->update();
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Barang berhasil disimpan.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button></div>');
                redirect("Barang");
            }
            $data["title"] = "Edit Data Barang";
            $data["data_Barang"] = $Barang->getById($id);
            if (!$data["data_Barang"]) show_404();
            $this->load->view('templates/header', $data);
            $this->load->view('templates/menu');
            $this->load->view('Barang/edit', $data);
            $this->load->view('templates/footer');
        }

        public function delete()
        {
            $id = $this->input->get('id');
            if (!isset($id)) show_404();
            $this->Barang_model->delete($id);
            $msg['success'] = true;
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Barang berhasil dihapus.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button></div>');
            $this->output->set_output(json_encode($msg));
        }
    }
