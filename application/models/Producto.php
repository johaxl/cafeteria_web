<?php
  class Producto extends CI_Model
  {
    function __construct()
    {
    		parent::__construct();

    }

    public function leerProd(){
      $this->db->select('*');
      $this->db->from('productos');
      return $this->db->get()->result();
    }
    public function eliminarProd($id_prod){
      $this->db->where('ID',$id_prod);
      $this->db->delete('productos');
    }
    public function crear($prod){
        $this->db->insert('productos', $prod);
    }
    public function modificar($id, $data) {
      $this->db->where('ID', $id);
      return $this->db->update('productos', $data);
    }

}//cierre llave