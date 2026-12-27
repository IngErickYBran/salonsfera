<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inicio extends CI_Controller {

	function __construct()
	{
		parent::__construct();
		$this->load->model('Inicio_model');
	}
//comienzo de pagina web ---------------------------------------------------------------------------------------
	public function index()
	{
		$this->load->view("Login_view");
	}
//login----------------------------------------------------------------------------------------------------------
	public function login($Mail_Us)
	{
		$this->creasesion( $Mail_Us );
		$this->Mail_Us = $Mail_Us;

		//*Se carga la vista del Inicio de la Página//
		redirect( base_url()."inicio/admin" );

	}

	public function iniciarSesion(){
		$Mail_Us = $this->input->post("Mail_Us");
		$password = $this->input->post("password");
		$data = array(
			"Mail_Us" => $Mail_Us,
			"password" => $password,
		);
		$datos = $this->Inicio_model->login($data);
		$obj["resultado"] = $datos != NULL;
		$obj["mensaje"] = $obj["resultado"] ? "Usuario Chido"  : "correo/contraseña incorrectos";
		$obj["usuarios"] = $datos;
		$this->output->set_content_type( "application/json" );
		echo json_encode( $obj );
	}
//Mostrar inicio--------------------------------------------------------------------------------------------------
	public function admin()
	{
		if ( $this->verificasesion() ) {
			$data = array(
				"Mail_Us" => $this->session->userdata( "Mail_Us" )
			);
			$this->load->view( "Inicio_view", $data );
		}
		else {
			redirect( base_url() );
		}
		
	}
//sesion-------------------------------------------------------------------------------------------------
	private function creasesion( $Mail_Us ) 
	{

		$this->session->set_userdata( "Mail_Us", $Mail_Us );

	}

	public function cierrasesion() 
	{

		$this->session->unset_userdata( "Mail_Us" );
		redirect( base_url() );

	}
//verificacion de correo------------------------------------------------------------------------------------------
	private function verificasesion() 
	{
		return $this->session->has_userdata( "Mail_Us");
				// && $this->session->userdata( "Mail_Us" ) == $this->Mail_Us;
			//die("Mail_Us");

	}

	public function verificacorreo()
	{

		$Mail_Us = $this->input->post("Mail_Us");
		$data = $this->Inicio_model->get_admin($Mail_Us);
		$obj["resultado"] = $data != NULL;
		$obj["mensaje"] = $obj["resultado"] !=NULL ?
		$data : "No existe el Usuario";

		echo json_encode($obj);

	}
/*
	public function reportes()
	{
		if ( $this->verificasesion() ) {
			$data = array(
				"Mail_Us" => $this->session->userdata( "Mail_Us" )
			);
			$this->load->view( "ReportesVentas_view", $data );
		}
		else {
			redirect( base_url() );
		}
		
	}
	*/
//Mostrar listado de datos-------------------------------------------------------------------------------------
	public function registroUsu()
	{
		if ( $this->verificasesion() ) {
			$data = array(
				"Mail_Us" => $this->session->userdata( "Mail_Us" )
			);
			$this->load->view( "Registro_Usuario_view", $data );
			
		}
		else {
			redirect( base_url() );
		}
		
	}

	public function agregarCat()
	{
		if ( $this->verificasesion() ) {
			$data = array(
				"Mail_Us" => $this->session->userdata( "Mail_Us" )
			);
			$this->load->view( "Agregar_Categoria_view", $data );
			
		}
		else {
			redirect( base_url() );
		}
		
	}

	
	public function categorias()
	{
		if ( $this->verificasesion() ) {
			$qr= $this->Inicio_model->get_type_serv();
			$data = array( );
			if ($qr!=NULL) {

				$data["resultado"] = $qr;
				$data["mensaje"] = "tipos de servicios encontrados";
				$data["Mail_Us"] = $this->session->userdata( "Mail_Us" );
			} else {
				$data["mensaje"] = "no se encontraron categorias";
			}

			$this->load->view( "Type_Serv_view", $data);
		}
		else {
			redirect( base_url() );
		}
		
	}

	public function categorias_inactiva()
	{
		if ( $this->verificasesion() ) {
			$qr= $this->Inicio_model->get_type_serv_inactive();
			$data = array( );
			if ($qr!=NULL) {

				$data["resultado"] = $qr;
				$data["mensaje"] = "tipos de servicios encontrados";
				$data["Mail_Us"] = $this->session->userdata( "Mail_Us" );
			} else {
				$data["mensaje"] = "no se encontraron categorias";
			}

			$this->load->view( "Type_Serv_view_inactive", $data);
		}
		else {
			redirect( base_url() );
		}
		
	}

	public function catalogoServicio()
	{
		if ( $this->verificasesion() ) {
			$qr= $this->Inicio_model->get_serv();
			$data = array( );
			if ($qr!=NULL) {
				$data["resultado"] = $qr;
				$data["mensaje"] = "servicios encontrados";
				$data["Mail_Us"] = $this->session->userdata( "Mail_Us" );
			} else {
				$data["mensaje"] = "no se encontraron servicios";
			}
			$this->load->view( "catalogo_servicio_view", $data);
		}
		else {
			redirect( base_url() );
		}
		
	}


	public function ServicioInactivo()
	{
		if ( $this->verificasesion() ) {
			$qr= $this->Inicio_model->get_serv_inactive();
			$data = array( );
			if ($qr!=NULL) {
				$data["resultado"] = $qr;
				$data["mensaje"] = "servicios encontrados";
				$data["Mail_Us"] = $this->session->userdata( "Mail_Us" );
			} else {
				$data["mensaje"] = "no se encontraron servicios";
			}
			$this->load->view( "servicio_inactivo_view", $data);
		}
		else {
			redirect( base_url() );
		}
		
	}


	public function modificacion()
	{
		if ( $this->verificasesion() ) {
			$qr= $this->Inicio_model->get_user();
			$data = array( );
			if ($qr!=NULL) {

				$data["resultado"] = $qr;
				$data["mensaje"] = "Usuarios encontrados";
				$data["Mail_Us"] = $this->session->userdata( "Mail_Us" );
			} else {
				$data["mensaje"] = "no se encontraron usuarios";
			}

			$this->load->view( "Modifica_Usu_view", $data);
		}
		else {
			redirect( base_url() );
		}
		
	}

	public function eliminar()
	{
		if ( $this->verificasesion() ) {
			$qr= $this->Inicio_model->get_user_deleted();
			$data = array( );
			if ($qr!=NULL) {

				$data["resultado"] = $qr;
				$data["mensaje"] = "Usuarios encontrados";
				$data["Mail_Us"] = $this->session->userdata( "Mail_Us" );
			} else {
				$data["mensaje"] = "no se encontraron usuarios";
			}
			$data["Mail_Us"] = $this->session->userdata( "Mail_Us" );
			$this->load->view( "blocked_Usu_view", $data);
		}
		else {
			redirect( base_url() );
		}
		
	}
//Modificaciones-----------------------------------------------------------------------------------------------
	public function modificarAdm()
	{

		$Mail_Us  = $this->input->get("Mail_Us");
		$Pass_Us = $this->input->get("Pass_Us");
		$Name_Adm = $this->input->get("Name_Adm");
		$Name_Adm2 = $this->input->get("Name_Adm2");
		$LName_Adm = $this->input->get("LName_Adm");
		$LName_M = $this->input->get("LName_M");
		$Status_Adm = $this->input->get("Status_Adm");

		$data_usu = array(
			"Mail_Us"            => $Mail_Us,
			"password"            => $Pass_Us,
		//);

		//$data_adm = array(
			"nombre1"            => $Name_Adm,
			"nombre2"            => $Name_Adm2,
			"apellidoPaterno"             => $LName_Adm,
			"apellidoMaterno"             => $LName_M,
			"estado"         => $Status_Adm,
			//"Mail_Us"            => $Mail_Us
		);
		$this->Inicio_model->modificar_usuario($data_usu);
		redirect(base_url().'Inicio/modificacion');

	}

	public function modificaUsu($Mail_Us)
	{
		if ( $this->verificasesion() ) {
			$qr=$this->Inicio_model->modificar_admin($Mail_Us);
			$data = array( );
				//"Mail_Us" => $this->session->userdata( "Mail_Us" )
			if ($qr!=NULL) {

				$data["resultado"] = $qr;
				$data["mensaje"] = "Usuario encontrado";
				$data["Mail_Us"] = $this->session->userdata( "Mail_Us" );
				$this->load->view( "Modifica_Admin_view", $data );
			} else {
					# code...
				$data["mensaje"] = "Usuario a modificar encontrado";
			}



		}
		else {
			redirect( base_url() );
		}

	}

	public function modificaCat($id_cat)
	{
		if ( $this->verificasesion() ) {
			$qr=$this->Inicio_model->modificar_cat($id_cat);
			$data = array( );
				//"Mail_Us" => $this->session->userdata( "Mail_Us" )
			if ($qr!=NULL) {

				$data["resultado"] = $qr;
				$data["mensaje"] = "categoria encontrado";
				$data["Mail_Us"] = $this->session->userdata( "Mail_Us" );
				$this->load->view( "Modifica_Cat_view", $data );
			} else {
					# code...
				$data["mensaje"] = "Categoria a modificar encontrado";
			}



		}
		else {
			redirect( base_url() );
		}

	}

	public function modificarCategoria()
	{

		$id_cat  = $this->input->get("id_cat");
		
		$nombre_cat = $this->input->get("nombre_cat");
		
		$descr_cat = $this->input->get("descr_cat");
		
		$estado_cat = $this->input->get("estado_cat");

		$data_cat = array(
			"id_cat"            => $id_cat,
			
		//);

		//$data_adm = array(
			"nombre_cat"            => $nombre_cat,
			
			"descr_cat"             => $descr_cat,
			
			"estado_cat"         => $estado_cat,
			//"Mail_Us"            => $Mail_Us
		);
		$this->Inicio_model->modificar_categoria($data_cat);
		redirect(base_url().'Inicio/categorias');

	}
//Agregaciones Altas o Registros---------------------------------------------------------------------------------
	public function registroAdm()
	{

		$Mail_Us  = $this->input->post("Mail_Us");
		$password = $this->input->post("password");
		$nombre1 = $this->input->post("nombre1");
		$nombre2 = $this->input->post("nombre2");
		$apellidoPaterno = $this->input->post("apellidoPaterno");
		$apellidoMaterno = $this->input->post("apellidoMaterno");
		$telefono = $this->input->post("telefono");

		$data_usu = array(
			"Mail_Us"            => $Mail_Us,
			"password"           => $password,
			"nombre1"            => $nombre1,
			"nombre2"            => $nombre2,
			"apellidoPaterno"    => $apellidoPaterno,
			"apellidoMaterno"    => $apellidoMaterno,
			"telefono"           => $telefono,
			"estado"             => 1,
		);

		$obj = $this->Inicio_model->registro($data_usu);
		$this->output->set_content_type( "application/json" );
		echo json_encode($obj);

	}

	public function nuevaCat()
	{

		$nombre_cat  = $this->input->post("nombre_cat");
		$descr_cat = $this->input->post("descr_cat");
		$data_cat = array(
			"nombre_cat"            => $nombre_cat,
			"descr_cat"    			=> $descr_cat,
			"estado_cat"            => 1,
		);

		$obj = $this->Inicio_model->insert_cat($data_cat);
		$this->output->set_content_type( "application/json" );
		echo json_encode($obj);

	}


	//ejemplos de funciones GRASA------------------------------------------------------------------------------
/*
	public function pedidos()
	{
		if ( $this->verificasesion() ) {
			$data = array(
				"Mail_Us" => $this->session->userdata( "Mail_Us" )
			);
			$this->load->view( "Pedidos_view", $data );
		}
		else {
			redirect( base_url() );
		}

	}

	public function menu()
	{
		if ( $this->verificasesion() ) {
			$data = array(
				"Mail_Us" => $this->session->userdata( "Mail_Us" )
			);
			$this->load->view( "Menu_view", $data );
		}
		else {
			redirect( base_url() );
		}

	}

	public function getVentas()
	{
		$obj["Orders"]=$this->Inicio_model->get_ventas();
		$obj["resultado"] = $obj["Orders"] != NULL;
		$obj["mensaje"] = $obj["Orders"] !=NULL ?
		"Consulta exitosa" : "No hay Ventas";

		echo json_encode($obj);

	}

	public function editarPlatillo()
	{
		if ( $this->verificasesion() ) {
			$data = array(
				"Mail_Us" => $this->session->userdata( "Mail_Us" )
			);
			$this->load->view( "Modifica_Menu_view", $data );
		}
		else {
			redirect( base_url() );
		}

	}

	public function agregarPlatillo()
	{
		if ( $this->verificasesion() ) {
			$data = array(
				"Mail_Us" => $this->session->userdata( "Mail_Us" )
			);
			$this->load->view( "Agrega_Menu_view", $data );
		}
		else {
			redirect( base_url() );
		}

	}*/

//conseguir datos------------------------------------------------------------------------------------------------------
/*	public function getVentasMes()
	{
		$obj["Orders"]=$this->Inicio_model->get_ventasMes();
		$obj["resultado"] = $obj["Orders"] != NULL;
		$obj["mensaje"] = $obj["Orders"] !=NULL ?
		"Consulta exitosa" : "No hay Ventas";

		echo json_encode($obj);

	}
*/
	public function getTypeServ()
	{
		$obj["TypeServ"]=$this->Inicio_model->get_type_serv();
		$obj["resultado"] = $obj["TypeServ"] != NULL;
		$obj["mensaje"] = $obj["TypeServ"] !=NULL ?
		"Consulta exitosa" : "No hay tipo de servicios";

		echo json_encode($obj);

	}

	public function getTypeServInactive()
	{
		$obj["TypeServ"]=$this->Inicio_model->get_type_serv_inactive();
		$obj["resultado"] = $obj["TypeServ"] != NULL;
		$obj["mensaje"] = $obj["TypeServ"] !=NULL ?
		"Consulta exitosa" : "No hay tipo de servicios";

		echo json_encode($obj);

	}

	public function getServ()
	{
		$obj["Serv"]=$this->Inicio_model->get_serv();
		$obj["resultado"] = $obj["Serv"] != NULL;
		$obj["mensaje"] = $obj["Serv"] !=NULL ?
		"Consulta exitosa" : "No hay tipo de servicios";

		echo json_encode($obj);

	}

	public function getServInactive()
	{
		$obj["Serv"]=$this->Inicio_model->get_serv_inactive();
		$obj["resultado"] = $obj["Serv"] != NULL;
		$obj["mensaje"] = $obj["Serv"] !=NULL ?
		"Consulta exitosa" : "No hay tipo de servicios";

		echo json_encode($obj);

	}

	public function getAdmin($correo)
	{
		$obj["Admins"]=$this->Inicio_model->get_admin();
		$obj["resultado"] = $obj["Admins"] != NULL;
		$obj["mensaje"] = $obj["Admins"] !=NULL ?
		"Consulta exitosa" : "No hay Admins";

		echo json_encode($obj);

	}

	public function getUser()
	{
		$obj["Users"]=$this->Inicio_model->get_user();
		$obj["resultado"] = $obj["Users"] != NULL;
		$obj["mensaje"] = $obj["Users"] !=NULL ?
		"Consulta exitosa" : "No hay Usuarios";

		echo json_encode($obj);

	}

	public function getUserDeleted()
	{
		$obj["Users"]=$this->Inicio_model->get_user_deleted();
		$obj["resultado"] = $obj["Users"] != NULL;
		$obj["mensaje"] = $obj["Users"] !=NULL ?
		"Consulta exitosa" : "No hay Usuarios bloqueados";

		echo json_encode($obj);

	}
//Desactivaciones-----------------------------------------------------------------------------------------------------------
	public function borraServ()
	{
		$id_serv=$this->input->post("id_serv");
		echo json_encode($this->Inicio_model->borrar_servicio($id_serv));
		//redirect(base_url().'Inicio/modificacion');

	}

	public function borraCategoria()
	{
		$id_cat=$this->input->post("id_cat");
		echo json_encode($this->Inicio_model->borrar_categoria($id_cat));
		//redirect(base_url().'Inicio/modificacion');

	}


	public function borraUsuario()
	{
		$Mail_Us=$this->input->post("Mail_Us");
		echo json_encode($this->Inicio_model->borrar_usuario($Mail_Us));
		//redirect(base_url().'Inicio/modificacion');

	}
//Activaciones--------------------------------------------------------------------------------------------------------------
	public function activaUsuario()
	{
		$Mail_Us=$this->input->post("Mail_Us");
		echo json_encode($this->Inicio_model->activar_usuario($Mail_Us));
		//redirect(base_url().'Inicio/modificacion');

	}

	public function activaCategoria()
	{
		$id_cat=$this->input->post("id_cat");
		echo json_encode($this->Inicio_model->activar_categoria($id_cat));
		//redirect(base_url().'Inicio/modificacion');

	}

	public function activaServ()
	{
		$id_serv=$this->input->post("id_serv");
		echo json_encode($this->Inicio_model->activar_servicio($id_serv));
		//redirect(base_url().'Inicio/modificacion');

	}

//verificacione-----------------------------------------------------------------------------------------------------------

}
