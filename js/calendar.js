document.addEventListener('DOMContentLoaded', function() {

    var calendarEl = document.getElementById('calendar');


        var calendar = new FullCalendar.Calendar(calendarEl, {

            initialView: 'dayGridMonth',

            events: "../php/check_appointments.php",

            eventSourceFailure: function(error){
                console.error("Error al cargar eventos: ", error);
            },
        
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },

            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },

            themeSystem: 'bootstrap5'


        });

        calendar.render();
      });