$(document).ready(function(){

        function compareValues(){

            let selected_value = $("#patients_appointment_date").val();

            if(!selected_value){
                alert("Selecciona una fecha");
                return false;
            }

            let actual_date = new Date();

            let day = actual_date.getDate();
            let month = actual_date.getMonth() + 1;
            let year = actual_date.getFullYear();

            let selected_date = new Date(selected_value);
        
            let selected_day = selected_date.getDate();
            let selected_month = selected_date.getMonth() + 1;
            let selected_year = selected_date.getFullYear();

            if(selected_year < year){
                alert("Fecha atrasada o no valida");
                return false;
            }

            else if(selected_year == year && selected_month < month){
                alert("Fecha atrasada o no válida");
                return false;
            }

            else if(selected_year == year && selected_month == month && selected_day < day){
                alert("Fecha atrasada o no válida");
                return false;
            }

            else{
                alert("Datos guardados con éxito");
                return true;
            }
        }

        $(".schedule_appointment").on("click", function(event){

           if(!compareValues()){
                event.preventDefault();
           }


        });
    });