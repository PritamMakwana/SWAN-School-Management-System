document.addEventListener("DOMContentLoaded", function() {
    var calendarEl = document.getElementById("fullcalendar");
    var calendar = new FullCalendar.Calendar(calendarEl, {
        themeSystem: "bootstrap",
        initialView: "dayGridMonth",
        timezone: 'local',
        headerToolbar: {
            left: "prev,next today",
            center: "title",
            right: "dayGridMonth,timeGridWeek,timeGridDay"
        },
        events: url
    });
    setTimeout(function() {
        calendar.render();
    }, 250)
});