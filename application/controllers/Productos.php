<?php

class Productos extends CI_Controller {

    public function __construct(){
		parent:: __construct();
		$this->load->model("Producto");
		$this->load->helper("form");
    }
	public function index()
	{
		$this->load->view('head');
		$this->load->view('nav');
		$data = array("mensaje" => "¡Elige lo mejor para ti!");
        $prod["productos"]=$this->Producto->leerProd();
		$this->load->view('header', $data);
		$this->load->view('catalogo/main', $prod);
		$this->load->view('footer');
	}
	public function admincat()
	{
		$this->load->view('head');
		$this->load->view('nav');
		$data = array("mensaje" => "Administración de los productos");
		$prod["productos"]=$this->Producto->leerProd();
		$this->load->view('header', $data);
		$this->load->view('catalogo/adminprod', $prod);
		$this->load->view('footer');
	}
	public function eliminar($id_prod){
		$this->Producto->eliminarProd($id_prod);
		redirect('Productos/admincat');
	}
	public function agregar() {
		$id = $this->input->post('id');
		$data = [
			'nombre' => $this->input->post('nombre'),
			'Tipo' => $this->input->post('tipo'),
			'descripcion' => $this->input->post('descripcion'),
			'precio' => $this->input->post('precio'),
			'imagen' => $this->input->post('imagen'),
			'disponible' => $this->input->post('disponible'),
		];
	
		if (empty($id)) {
			// Crear nuevo producto
			$this->Producto->crear($data);
		} else {
			// Actualizar producto existente
			$this->Producto->modificar($id, $data);
		}
	
		redirect('Productos/admincat');
	}
}