<?php

class Inicio_model extends CI_Model
{
	public function __construct(){
		parent::__construct();
        // Permitimos el acceso al API desde cualquier URL (origen)
		header('Access-Control-Allow-Origin: *');

		
		$this->load->helper('form');
		$this->load->helper('url');
	}

	public function login($data){
		$this->db->where("Mail_Us", $data["Mail_Us"]);
		$this->db->where("password", $data["password"]);
		$this->db->where("estado", "1");
		$rs = $this->db->get("usuarios");
		$obj["resultado"] = $rs->num_rows() > 0;
		$obj["mensaje"] = $obj["resultado"] ? "Usuario registrado" : "Usuario inexistente";
		return $rs->num_rows() == 1 ? $rs->row() : NULL;
	}
//Conseguir datos----------------------------------------------------------------------------------
	public function get_ventas()
	{
		$this->db->select("count(Date_Ord) as Ord, Date_Ord");
		$this->db->from("Orders");
		$this->db->where("Date_Ord BETWEEN 20210222 and 20210228" );
		$this->db->group_by("Date_Ord");
		$rs = $this->db->get();
		return $rs->num_rows() == 0 ? NULL : $rs->result();
	}

	
	public function get_type_serv()
	{
		$this->db->select("*");
		$this->db->from("categoria");
		$this->db->where("estado_cat", "1");
		$rs = $this->db->get();
		return $rs->num_rows() == 0 ? NULL : $rs->result();
	}

	public function get_type_serv_inactive()
	{
		$this->db->select("*");
		$this->db->from("categoria");
		$this->db->where("estado_cat", "0");
		$rs = $this->db->get();
		return $rs->num_rows() == 0 ? NULL : $rs->result();
	}

	public function get_serv()
	{
		$this->db->select("*");
		$this->db->from("servicio");
		$this->db->join("categoria", "categoria.id_cat = servicio.id_cat");
		$this->db->where("estado_serv", "1");
		$this->db->order_by("categoria.id_cat");
		$rs = $this->db->get();
		return $rs->num_rows() == 0 ? NULL : $rs->result();
	}

	public function get_serv_inactive()
	{
		$this->db->select("*");
		$this->db->from("servicio");
		$this->db->where("estado_serv", "0");
		$this->db->order_by("id_cat");
		$rs = $this->db->get();
		return $rs->num_rows() == 0 ? NULL : $rs->result();
	}

	public function get_user()
	{
		$this->db->select("*");
		$this->db->from("usuarios");
		$this->db->where("estado", "1");
		$rs = $this->db->get();
		return $rs->num_rows() == 0 ? NULL : $rs->result();
	}


	public function get_user_deleted()
	{
		$this->db->select("*");
		$this->db->from("usuarios");
		$this->db->where("estado", "0");
		$rs = $this->db->get();
		return $rs->num_rows() == 0 ? NULL : $rs->result();
	}

	public function get_ventasMes()
	{
		$this->db->select("count(Date_Ord) as Ord, Date_Ord");
		$this->db->from("Orders");
		$this->db->like("Date_Ord", "2021-02");
		$this->db->group_by("Date_Ord");
		$rs = $this->db->get();
		return $rs->num_rows() == 0 ? NULL : $rs->result();
	}

	public function get_admin($Mail_Us)
	{
		$this->db->where("Mail_Us",$Mail_Us);
		$rs = $this->db->get("usuarios");

		return $rs->num_rows() == 0 ? NULL : ($rs->row())->estado;
		
	}
//Insert de Datos---------------------------------------
	public function registro($data_usu)
	{
		
		$this->db->where("Mail_Us", $data_usu['Mail_Us']);
		$rs = $this->db->get("usuarios");
		$obj["resultado"] = $rs->num_rows() > 0;
		if($obj['resultado']){
			$obj['mensaje'] = "Correo ya existente";
			$obj['estado'] = FALSE; 
		}else{
			$this->db->insert('usuarios', $data_usu);
			$obj['estado'] = TRUE; 
			$obj[ "resultado" ] = $this->db->affected_rows() > 0;
			$obj[ "mensaje" ]   = $obj[ "resultado" ] ?
			"Usuario registrado" : "No se registró al usuario";

		}
		return $obj;
	}

	public function insert_cat($data_cat)
	{
		
		$this->db->where("nombre_cat", $data_cat['nombre_cat']);
		$rs = $this->db->get("categoria");
		$obj["resultado"] = $rs->num_rows() > 0;
		if($obj['resultado']){
			$obj['mensaje'] = "Categoria ya existente";
			$obj['estado'] = FALSE; 
		}else{
			$this->db->insert('categoria', $data_cat);
			$obj['estado'] = TRUE; 
			$obj[ "resultado" ] = $this->db->affected_rows() > 0;
			$obj[ "mensaje" ]   = $obj[ "resultado" ] ?
			"categoria registrada, revisar en la sección correspondiente" : "No se registró al usuario";

		}
		return $obj;
	}
//Delete de datos -----------------------------------------------------------------------------
	public function borrar_servicio($id_serv)
	{

		$this->db->where("id_serv",$id_serv);
		$rs = $this->db->get("servicio");
		$obj["resultado"] = $rs->num_rows()==1;
		

		if ($obj["resultado"]) 
		{
			$this->db->where("id_serv",$id_serv);
			$this->db->update("servicio", $data = array('estado_serv' => "0" ));
			$obj["resultado"] = $this->db->affected_rows()>0;
			$obj["mensaje"] = $obj["resultado"] ? 
			"Servicio desactivada" : "No se pudo desactivar la servicio";

		}
		else
		{

			$obj["mensaje"] = "No existe el Servicio";

		}

		return $obj;
	}

	public function borrar_categoria($id_cat)
	{

		$this->db->where("id_cat",$id_cat);
		$rs = $this->db->get("categoria");
		$obj["resultado"] = $rs->num_rows()==1;
		

		if ($obj["resultado"]) 
		{
			$this->db->where("id_cat",$id_cat);
			$this->db->update("categoria", $data = array('estado_cat' => "0" ));
			$obj["resultado"] = $this->db->affected_rows()>0;
			$obj["mensaje"] = $obj["resultado"] ? 
			"Categoria desactivada" : "No se pudo desactivar la categoria";

		}
		else
		{

			$obj["mensaje"] = "No existe el Categoria";

		}

		return $obj;
	}

	public function borrar_usuario($Mail_Us)
	{

		$this->db->where("Mail_Us",$Mail_Us);
		$rs = $this->db->get("usuarios");
		$obj["resultado"] = $rs->num_rows()==1;
		

		if ($obj["resultado"]) 
		{
			$this->db->where("Mail_Us",$Mail_Us);
			$this->db->update("usuarios", $data = array('estado' => "0" ));
			$obj["resultado"] = $this->db->affected_rows()>0;
			$obj["mensaje"] = $obj["resultado"] ? 
			"Usuario desactivado" : "No se pudo desactivar al usuario";

		}
		else
		{

			$obj["mensaje"] = "No existe el Cliente";

		}

		return $obj;
	}
//Activate datos-----------------------------------------------------------------------------------
	public function activar_usuario($Mail_Us)
	{

		$this->db->where("Mail_Us",$Mail_Us);
		$rs = $this->db->get("usuarios");
		$obj["resultado"] = $rs->num_rows()==1;
		

		if ($obj["resultado"]) 
		{
			$this->db->where("Mail_Us",$Mail_Us);
			$this->db->update("usuarios", $data = array('estado' => "1" ));
			$obj["resultado"] = $this->db->affected_rows()>0;
			$obj["mensaje"] = $obj["resultado"] ? 
			"Usuario activado" : "No se pudo activar al usuario";

		}
		else
		{

			$obj["mensaje"] = "No existe el Cliente";

		}

		return $obj;
	}

	public function activar_categoria($id_cat)
	{

		$this->db->where("id_cat",$id_cat);
		$rs = $this->db->get("categoria");
		$obj["resultado"] = $rs->num_rows()==1;
		

		if ($obj["resultado"]) 
		{
			$this->db->where("id_cat",$id_cat);
			$this->db->update("categoria", $data = array('estado_cat' => "1" ));
			$obj["resultado"] = $this->db->affected_rows()>0;
			$obj["mensaje"] = $obj["resultado"] ? 
			"categoria activada nuevamente" : "No se pudo activar la categoria";

		}
		else
		{

			$obj["mensaje"] = "No existe la categoria";

		}

		return $obj;
	}

	public function activar_servicio($id_serv)
	{

		$this->db->where("id_serv",$id_serv);
		$rs = $this->db->get("servicio");
		$obj["resultado"] = $rs->num_rows()==1;
		

		if ($obj["resultado"]) 
		{
			$this->db->where("id_serv",$id_serv);
			$this->db->update("servicio", $data = array('estado_serv' => "1" ));
			$obj["resultado"] = $this->db->affected_rows()>0;
			$obj["mensaje"] = $obj["resultado"] ? 
			"servicio activado nuevamente" : "No se pudo activar servicio";

		}
		else
		{

			$obj["mensaje"] = "No existe servicio";

		}

		return $obj;
	}
//Modificar datos---------------------------------------------------------------------------------
	public function modificar_cat($id_cat)
	{ 
		$this->db->from('categoria');
		$this->db->where("id_cat",$id_cat);
		//$this->db->join('admin', 'admin.Mail_Us=User.Mail_Us');
		$rs = $this->db->get( );
		$obj["resultado"] = $rs->num_rows()==1;

		return $rs->num_rows() == 0 ? NULL : $rs->result();


	}
//consuslta usario admin
	//$this->db->from('User');
	//$this->db->join('admin', 'admin.Mail_Us=User.Mail_Us');
	//
	//
	public function modificar_admin($Mail_Us )
	{ 
		$this->db->from('usuarios');
		$this->db->where("Mail_Us",$Mail_Us);
		//$this->db->join('admin', 'admin.Mail_Us=User.Mail_Us');
		$rs = $this->db->get( );
		$obj["resultado"] = $rs->num_rows()==1;

		return $rs->num_rows() == 0 ? NULL : $rs->result();


	}

	public function modificar_usuario($data_usu)
	{

		$this->db->where("Mail_Us",$data_usu['Mail_Us']);
		$rs = $this->db->get("usuarios");
		$obj["resultado"] = $rs->num_rows()==1;
		if ($obj["resultado"]) 
		{

			$this->db->where("Mail_Us",$data_usu['Mail_Us']);
			//$this->db->update("admin", $data_adm);
			//$this->db->where("Mail_Us",$data_usu['Mail_Us']);
			$this->db->update("usuarios", $data_usu);
			$obj["resultado"] = $this->db->affected_rows()>0;

			$obj["mensaje"] = $obj["resultado"] ? 
			"Admin modificado" : "No se pudo modificar al Admin";

		}
		else
		{

			$obj["mensaje"] = "No existe el Cliente";

		}

		return $obj;
	}

	public function modificar_categoria($data_cat)
	{

		$this->db->where("id_cat",$data_cat['id_cat']);
		$rs = $this->db->get("categoria");
		$obj["resultado"] = $rs->num_rows()==1;
		if ($obj["resultado"]) 
		{

			$this->db->where("id_cat",$data_cat['id_cat']);
			//$this->db->update("admin", $data_adm);
			//$this->db->where("id_cat",$data_cat['id_cat']);
			$this->db->update("categoria", $data_cat);
			$obj["resultado"] = $this->db->affected_rows()>0;

			$obj["mensaje"] = $obj["resultado"] ? 
			"Admin modificado" : "No se pudo modificar al Admin";

		}
		else
		{

			$obj["mensaje"] = "No existe el Cliente";

		}

		return $obj;
	}

}
//------------------------------------------------------------------------------------------------
?>

