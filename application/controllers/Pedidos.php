<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pedidos extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pedido');
        $this->load->helper('form');
    }
    public function index(){
        $data['pedidos'] = $this->Pedido->obtener_pedidos();
        $this->load->view('head');
        $this->load->view('nav');
        $men = array("mensaje" => "¡Pedidos realizados!");
        $this->load->view('header', $men);
        $this->load->view('pedidos/main', $data);
        $this->load->view('footer');
    }

    public function guardar_pedido() {
        $nombre_cliente = $this->input->post('nombre');
        $apellido_cliente = $this->input->post('apellido');
        $precio_total = $this->input->post('precio');

        // Guardar el pedido
        $pedido_id = $this->Pedido->guardar_pedido($nombre_cliente, $apellido_cliente, $precio_total);

        // Guardar los productos del pedido
        $productos = $this->input->post('productos'); // Este debe ser un array de productos
        foreach ($productos as $producto) {
            $this->Pedido->guardar_producto_pedido($pedido_id, $producto);
        }

        // Redireccionar a una página de éxito o mostrar un mensaje
        redirect('welcome');
    }

    public function finalizar(){
        // Obtener los datos del formulario
        $id_pedido = $this->input->post('id_pedido');
        $mesa = $this->input->post('mesa');

        // Obtener los detalles del pedido
        $pedido = $this->Pedido->obtener_pedido_por_id($id_pedido);

        // Guardar en la tabla transacciones solo una vez por pedido
        $data = array(
            'id_pedido' => $id_pedido,
            'id_detalle' => $pedido['id'], // Usamos el id del pedido como id_detalle
        );
        $this->Pedido->insertar_transaccion($data);

        // Lógica adicional para finalizar el pedido
        // Por ejemplo, actualizar el estado del pedido a "finalizado"
        $this->Pedido->finalizar_pedido($id_pedido, $mesa);

        // Redireccionar o mostrar mensaje de éxito
        redirect('pedidos');
    }
}
?>
