<?php

class Login extends CI_Controller {

    public function __construct(){
		parent:: __construct();
        $this->load->helper('form');
        $this->load->model('Admin');
    }
	public function index()
	{
		$this->load->view('head');
		$this->load->view('guest/navcli');
		$this->load->view('guest/login');
		$this->load->view('footer');
	}
    public function ingreso(){
        $nomAdmin = $this->input->post('usuario');
        $passAdmin = $this->input->post('password');
        $ingresoAdmin=$this->Admin->ingreso($nomAdmin, $passAdmin);
        if($ingresoAdmin == true){
            redirect('vistasadmin');
        }else{
            $this->session->set_flashdata('error', 'Fallo al iniciar sesión...');
            /*echo "<script> alert('Fallo al inciar sesion...')</script>";*/
            redirect('login');
        }
    }
}