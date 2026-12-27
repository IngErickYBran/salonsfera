$(document).ready(function(){

	$("#btn-registro").click(function(e)
	{

		$.ajax(
		{

			"url" : base_url + "inicio/registroAdm",
			"type" : "post",
			"data" : {
				"Mail_Us" : $("#Mail_Us").val(),
				"password" : $("#password").val(),
				"nombre1" : $("#nombre1").val(),
				"nombre2" : $("#nombre2").val(),
				"apellidoPaterno" : $("#apellidoPaterno").val(),
				"apellidoMaterno" : $("#apellidoMaterno").val(),
				"telefono" : $("#telefono").val()
			},
			"dataType" : "json",
			complete : function(json){
				if(json.responseJSON.estado == true){
					alert(json.responseJSON.mensaje);
					window.location.replace(base_url + "inicio/registroUsu");
				}else{
					alert("Algo falló");
				}
			}


		});

	});
});