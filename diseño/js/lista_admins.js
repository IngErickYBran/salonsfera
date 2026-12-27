$(document).ready(function(){

	//Consumir servicio de getpromociones

	$.ajax({
		"url" : "http://dtai.uteq.edu.mx/~yaneri191/estadia/salonsfera/inicio/getUser",
		"dataType" : "json",
		"success"  : function(obj){
			if (obj.resultado) {
				//Llenar tabla

				var tabla = $("#tabla-admins tbody");
				$.each(obj.Users,function(i,p){
					tabla.append('<tr>'+
						'<td class="text-center">'+ p.nombre1+' '+p.nombre2+'</td>'+
						'<td class="text-center">'+ p.apellidoPaterno+' '+p.apellidoMaterno+'</td>'+
						'<td class="text-center">'+ p.telefono+'</td>'+
						'<td class="text-center">'+ p.Mail_Us+'</td>'+
						'<td class="text-center"><button class="btn text-white" style="background-color: #A01127" data-toggle="modal" data-target="#modal-borrar" data-usuario="'+
						p.nombre1+'" data-MailUs="'+
						p.Mail_Us+'" onclick="borra_admin(this)"><i class="fas fa-trash"></i></button>&nbsp;&nbsp;<a href="http://dtai.uteq.edu.mx/~yaneri191/estadia/salonsfera/inicio/modificaUsu/'+p.Mail_Us+'"><button id="btn-modificar"class="btn text-white" style="background-color:#444242"type="submit"><i class="fas fa-edit text-white text-center"></i></button></a></td>"'+
						'</tr>'
						);
				});
			}
			else{
				$("tabla-admins").hide();
				muestra_mensaje("danger",obj.mensaje);
			}
		}
	});

	$("#btn-confirmar-baja").click(function(e){
		$.ajax({
			"url" : base_url+"/inicio/borraUsuario",
			"type": "post",
			"data": {
				"Mail_Us" : $(this).attr("data-MailUs")
			},
			"dataType" : "json",
			"success" : function(obj){
				if (obj.resultado) {
					muestra_mensaje("success",obj.mensaje);
					setTimeout(function(){
						location.reload();
					},2000);
				}
				else{
					muestra_mensaje("danger",obj.mensaje);
				}
			}
		});
	});

});


function borra_admin( btn ) {
	//$( "#modal-borrar-nomproducto" ).html( btn.getAttribute( "data-nomproducto" ) );
	$( "#btn-confirmar-baja" ).attr( 
		"data-MailUs", btn.getAttribute( "data-MailUs" ) );
}

function muestra_mensaje(tipo,mensaje){

	switch(tipo){
		case "danger" : aviso = "ERROR"; break;
		case "success" : aviso = "EXITO"; break;
		case "warning" : aviso = "ADVERTENCIA"; break;
		case "info" : aviso = "INFORMACION"; break;
		default : aviso ="AVISO"; break;
	}


	$("#mensaje").html('<div class="alert alert-'+
		tipo +' alert-dismissible fade show" role="alert" style="position:absolute;bottom:20px;width:50%;"><strong>'+
		aviso+':</strong>'+
		mensaje+'<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');

	setTimeout(function() {
		$("#mensaje").html("");
	}, 2000);

}