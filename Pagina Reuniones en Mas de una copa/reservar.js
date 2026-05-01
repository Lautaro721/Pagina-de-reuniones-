/* ==============================
   ELEMENTOS DEL DOM
============================== */
const calendarDays = document.getElementById("calendarDays");
const monthYear = document.getElementById("monthYear");
const prevMonth = document.getElementById("prevMonth");
const nextMonth = document.getElementById("nextMonth");

const form = document.getElementById("reservationForm");
const selectedDateSpan = document.getElementById("selectedDate");
const selectedDateInput = document.getElementById("selectedDateInput"); // input hidden para enviar a PHP

let currentDate = new Date();
let selectedDay = null;

/* ==============================
   DÍAS OCUPADOS (simulación)
   🔹 En producción, estos vendrán de MySQL
============================== */
const bookedDates = ["2026-01-20","2026-01-25"];

/* ==============================
   RENDERIZAR CALENDARIO
============================== */
function renderCalendar() {
    calendarDays.innerHTML = "";

    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();

    // Mostrar mes y año
    monthYear.textContent = currentDate.toLocaleDateString("es-ES", {
        month: "long",
        year: "numeric"
    });

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    // Espacios vacíos antes del primer día
    for (let i = 0; i < firstDay; i++) {
        calendarDays.innerHTML += `<div></div>`;
    }

    // Crear cada día del mes
    for (let day = 1; day <= daysInMonth; day++) {
        const dateStr = `${year}-${String(month + 1).padStart(2,"0")}-${String(day).padStart(2,"0")}`;
        const today = new Date();
        today.setHours(0,0,0,0);
        const thisDay = new Date(year, month, day);

        const div = document.createElement("div");
        div.textContent = day;
        div.classList.add("day");

        // Día no disponible
        if(thisDay < today || bookedDates.includes(dateStr)){
            div.classList.add("unavailable");
        } 
        // Día disponible
        else {
            div.classList.add("available");
            div.onclick = () => selectDate(div, dateStr);
        }

        calendarDays.appendChild(div);
    }
}

/* ==============================
   SELECCIONAR DÍA
============================== */
function selectDate(element, dateStr){
    // Quitar selección previa
    document.querySelectorAll(".day").forEach(d => d.classList.remove("selected"));

    // Marcar el día seleccionado
    element.classList.add("selected");

    // Guardar la fecha seleccionada
    selectedDay = dateStr;
    selectedDateSpan.textContent = dateStr;

    // Guardar en input oculto para enviar a PHP/MySQL
    if(selectedDateInput) selectedDateInput.value = dateStr;

    // Mostrar formulario si estaba oculto
    form.classList.remove("hidden");
}

/* ==============================
   BOTONES DE NAVEGACIÓN MES
============================== */
prevMonth.onclick = () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar();
};

nextMonth.onclick = () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar();
};

/* ==============================
   INICIALIZAR CALENDARIO
============================== */
renderCalendar();
