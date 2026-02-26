<?php

class Historiales extends CI_Controller {

    public function __construct(){
		parent:: __construct();
        $this->load->helper('form');
        $this->load->model('Pedido');
    }
	public function index()
	{
		$this->load->view('head');
		$this->load->view('nav');
        $men = array("mensaje" => "Historial");
        $this->load->view('header', $men);
        $fecha = $this->input->post('fecha');
        $data['transacciones'] = $this->Pedido->get_transacciones();
        foreach ($data['transacciones'] as &$transaccion) {
            $transaccion['detalles_pedido'] = $this->Pedido->obtener_detalles_completos_pedido($transaccion['id_pedido']);
        }
		$this->load->view('pedidos/verpedidos', $data);
		$this->load->view('footer');
	}
}