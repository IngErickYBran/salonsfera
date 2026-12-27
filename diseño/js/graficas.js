$(document).ready(function(){

	$.ajax({
		"url" : "http://localhost/Garsoon/inicio/getVentas",
		"dataType" : "json",
		"success"  : function(obj){
			if (obj.resultado) {
				//Llenar tabla

				var grafica = $("#graf");
				$.each(obj.Orders,function(i,p){
					grafica.append(p.Date_Ord + p.DATE);
	});
	}
			else{
				$("container").hide();
			}
		}
	});

	$.ajax({
		"url" : "http://localhost/Garsoon/inicio/getVentas",
		"dataType" : "json",
		"success"  : function(obj){
			if (obj.resultado) {
				//Llenar tabla

				var grafica = $("#containers");
				$.each(obj.Orders,function(i,p){
					grafica.append(p.Date_Ord + p.DATE);
				
	});
	}
			else{
				$("containers").hide();
			}
		}
	});

	$.ajax({
		"url" : "http://localhost/Garsoon/inicio/getVentas",
		"dataType" : "json",
		"success"  : function(obj){
			if (obj.resultado) {
				//Llenar tabla

				var grafica = $("#container1");
				$.each(obj.Orders,function(i,p){
					grafica.append(p.Date_Ord + p.DATE);
				
	});
	}
			else{
				$("container1").hide();
			}
		}
	});

	$.ajax({
		"url" : "http://localhost/Garsoon/inicio/getVentas",
		"dataType" : "json",
		"success"  : function(obj){
			if (obj.resultado) {
				//Llenar tabla

				var grafica = $("#containers2");
				$.each(obj.Orders,function(i,p){
					grafica.append(p.Date_Ord + p.DATE);
				
	});
	}
			else{
				$("containers2").hide();
			}
		}
	});
});