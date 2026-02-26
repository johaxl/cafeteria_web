<?php

class VistasAdmin extends CI_Controller {

    public function __construct(){
		parent:: __construct();
		$this->load->model("Producto");
		$this->load->helper("form");
    }
	public function index()
	{
		$this->load->view('head');
		$this->load->view('nav');
		$data = array("mensaje" => "El café ayuda a quien duerme poco y sueña mucho");
		$this->load->view('header', $data);
		$this->load->view('contenido/main');
		$this->load->view('footer');
	}
}