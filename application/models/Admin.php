<?php
  class Admin extends CI_Model
  {
	public function ingreso($nomAdmin, $passAdmin){
		/*$this->db->select('usuario, pass');
      	$this->db->from('admin');*/
		$this->db->where('usuario', $nomAdmin);
		$this->db->where('pass', $passAdmin);
		$usuario=$this->db->get("admin");
		if($usuario->num_rows()>0){
			return true;
		  }else{
		  return false;
		}
	}



  }//Cierre de la clase
?>