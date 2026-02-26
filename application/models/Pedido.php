<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pedido extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function guardar_pedido($nombre_cliente, $apellido_cliente, $precio_total) {
        $data = array(
            'nombre_cliente' => $nombre_cliente,
            'apellido_cliente' => $apellido_cliente,
            'precio_total' => $precio_total,
            'estado'=> 'activo'
        );
        $this->db->insert('pedidos', $data);
        return $this->db->insert_id();
    }

    public function guardar_producto_pedido($pedido_id, $producto) {
        $data = array(
            'pedido_id' => $pedido_id,
            'nombre_producto' => $producto['nombre'],
            'precio_producto' => $producto['precio'],
            'cantidad' => $producto['cantidad'],
            'subtotal' => $producto['subtotal']
        );
        $this->db->insert('productos_pedido', $data);
    }

    public function obtener_pedidos() {
        $this->db->select('pedidos.*, GROUP_CONCAT(productos_pedido.nombre_producto SEPARATOR ", ") as productos, GROUP_CONCAT(productos_pedido.precio_producto SEPARATOR ", ") as precios, GROUP_CONCAT(productos_pedido.cantidad SEPARATOR ", ") as cantidades, GROUP_CONCAT(productos_pedido.subtotal SEPARATOR ", ") as subtotales');
        $this->db->from('pedidos');
        $this->db->join('productos_pedido', 'pedidos.id = productos_pedido.pedido_id');
        $this->db->group_by('pedidos.id');
        $query = $this->db->get();
        return $query->result_array();
    }
    public function obtener_detalles_completos_pedido($id_pedido) {
        $this->db->select('pedidos.*, 
                           GROUP_CONCAT(productos_pedido.nombre_producto SEPARATOR ", ") as productos, 
                           GROUP_CONCAT(productos_pedido.precio_producto SEPARATOR ", ") as precios, 
                           GROUP_CONCAT(productos_pedido.cantidad SEPARATOR ", ") as cantidades, 
                           GROUP_CONCAT(productos_pedido.subtotal SEPARATOR ", ") as subtotales');
        $this->db->from('pedidos');
        $this->db->join('productos_pedido', 'pedidos.id = productos_pedido.pedido_id');
        $this->db->where('pedidos.id', $id_pedido);
        $this->db->group_by('pedidos.id');
        $query = $this->db->get();
        return $query->row_array();
    }

    public function insertar_transaccion($data) {
        $this->db->insert('transaccion', $data);
    }

    public function get_transacciones($fecha = null) {
        if ($fecha) {
            $this->db->where('DATE(fecha)', $fecha);
        }
        $query = $this->db->get('transaccion');
        return $query->result_array();
    }
    public function obtener_detalles_pedido($pedido_id) {
        $this->db->where('pedido_id', $pedido_id);
        $query = $this->db->get('productos_pedido');
        return $query->result_array();
    }
    public function finalizar_pedido($id_pedido, $mesa) {
        // Aquí puedes actualizar el estado del pedido a "finalizado" si tienes un campo de estado
        // Por ejemplo:
        $this->db->set('estado', 'finalizado');
        $this->db->set('mesa', $mesa);
        $this->db->where('id', $id_pedido);
        $this->db->update('pedidos');
    }
    public function obtener_pedido_por_id($id_pedido) {
        $this->db->where('id', $id_pedido);
        $query = $this->db->get('pedidos');
        return $query->row_array();
    }
    

}
?>
