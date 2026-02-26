<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
	
	public function __construct(){
		parent:: __construct();
		$this->load->model("Producto");
		$this->load->helper("form");
    }

	public function index()
	{
		$this->load->view('head');
		$this->load->view('guest/navcli');
		$data = array("mensaje" => "El café ayuda a quien duerme poco y sueña mucho");
		$this->load->view('header', $data);
		$this->load->view('contenido/main');
		$this->load->view('footer');
	}

	public function productoscli()
	{
		$this->load->view('head');
		$this->load->view('guest/navcli');
		$data = array("mensaje" => "¡Elige lo mejor para ti!");
        $prod["productos"]=$this->Producto->leerProd();
		$this->load->view('header', $data);
		$this->load->view('catalogo/main', $prod);
		$this->load->view('footer');
	}
	public function logincli()
	{
		$this->load->view('head');
		$this->load->view('guest/navcli');
		$this->load->view('guest/login');
		$this->load->view('footer');
	}
	public function compra() {
        // Obtener datos del formulario
        $id = $this->input->post('id');
        $nombre = $this->input->post('nombre');
        $precio = $this->input->post('precio');
        $descripcion = $this->input->post('descripcion');
        $imagen = $this->input->post('imagen');
        $tipo = $this->input->post('tipo');

        // Obtener el carrito actual de la sesión
        $carrito = $this->session->userdata('carrito');
        if (!$carrito) {
            $carrito = []; // Crear un carrito vacío si no existe
        }

        // Añadir el nuevo producto al carrito o actualizar la cantidad si ya existe
        $encontrado = false;
        foreach ($carrito as &$producto) {
            if ($producto['id'] == $id) {
                $producto['cantidad']++;
                $encontrado = true;
                break;
            }
        }
        if ($encontrado == false) {
            $carrito[] = [
                'id' => $id,
                'nombre' => $nombre,
                'precio' => $precio,
                'descripcion' => $descripcion,
                'imagen' => $imagen,
                'tipo' => $tipo,
                'cantidad' => 1
            ];
        }

        // Guardar el carrito actualizado en la sesión
        $this->session->set_userdata('carrito', $carrito);

        // Redirigir a la página del carrito de compras
        redirect('welcome/carrito');
    }
	public function carrito() {
        // Obtener el carrito de la sesión
        $carrito = $this->session->userdata('carrito');
		$this->load->view('head');
		$this->load->view('guest/navcli');
		$data = array("mensaje" => "¡Compralo!");
		$this->load->view('header', $data);
        // Pasar el carrito a la vista
        $this->load->view('guest/carrito', ['carrito' => $carrito]);
		$this->load->view('footer');
    }

	public function actualizar_cantidad() {
        $id = $this->input->post('id');
        $cantidad = $this->input->post('cantidad');

        $carrito = $this->session->userdata('carrito');
        foreach ($carrito as &$producto) {
            if ($producto['id'] == $id) {
                $producto['cantidad'] = $cantidad;
                break;
            }
        }
        $this->session->set_userdata('carrito', $carrito);

        redirect('welcome/carrito');
    }

	public function eliminar_producto($id) {
        $carrito = $this->session->userdata('carrito');
        foreach ($carrito as $key => $producto) {
            if ($producto['id'] == $id) {
                unset($carrito[$key]);
                break;
            }
        }
        $this->session->set_userdata('carrito', $carrito);

        redirect('welcome/carrito');
    }
}
