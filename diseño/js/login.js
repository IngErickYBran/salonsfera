//
//$(document).ready(function(){
//	
//	$("#btn-entrar").click(function(e)
//	{
//
//		$.ajax(
//		{
//
//			"url" : "http://dtai.uteq.edu.mx/~yaneri191/estadia/salonsfera/inicio/verificacorreo",
//			"type" : "post",
//			"data" : {
//				"Mail_Us" : $("#Mail_Us").val(),
//				"password": $("#password").val()
//			},
//			"dataType" : "json",
//			"success" : function(obj) 
//			{
//
//				if (obj.resultado) 
//				{
//						/*alert(base_url + "inicio/login/" 
//						+ $( "#Mail_Us" ).val());*/
//
//						$( location ).attr( 
//							"href","http://dtai.uteq.edu.mx/~yaneri191/estadia/salonsfera/inicio/login/" 
//							+ $( "#Mail_Us" ).val() );
//
//					}
//					else
//					{
//						alert("Accesso Denegado");
//						//$(location).attr("href", base_url + "inicio/principal");
//
//					}
//
//				}
//
//			});
//
//	});
//});

$(document).ready(function(){


	$("#btn-entrar").click(function(e)
	{
		$.ajax(
		{

			"url" :  "http://dtai.uteq.edu.mx/~yaneri191/estadia/salonsfera/inicio/iniciarSesion",
			"type" : "post",
			"data" : {
				"Mail_Us" : $("#Mail_Us").val(),
				"password" : $("#password").val(),

			},
			"dataType" : "json",
			complete : function(json){
				if(json.responseJSON.resultado != null)
				{
					if (json.responseJSON.mensaje == "Usuario Chido") 
					{
						$( location ).attr( 
							"href","http://dtai.uteq.edu.mx/~yaneri191/estadia/salonsfera/inicio/login/" 
							+ $( "#Mail_Us" ).val() );
					}
					else
					{
						alert(json.responseJSON.mensaje); 
					}
				}
				else
				{
					alert("Algo falló");
				}
			}

		});
	});

});