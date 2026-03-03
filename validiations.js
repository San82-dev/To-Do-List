
document.addEventListener("DOMContentLoaded", function(){
    const form = document.getElementById("formTarea");
    if(!form) return;
    const tituloInput = document.querySelector("[name='titulo']");
    const fechaInput = document.querySelector("[name='fecha_limite']");
    const hoy = new Date();
    hoy.setHours(0,0,0,0);
    const hoyISO = hoy.toISOString().split("T")[0];
    fechaInput.min = hoyISO;
    form.addEventListener("submit", function(e){
        const titulo = tituloInput.value.trim();
        const fechaSeleccionada = new Date(fechaInput.value);
        fechaSeleccionada.setHours(0,0,0,0);
        if(titulo.length < 5){
            alert("El título debe tener mínimo 5 caracteres.");
            e.preventDefault();
            return;
        }
        if(fechaSeleccionada < hoy){
            alert("No puedes seleccionar una fecha pasada.");
            e.preventDefault();
            return;
        }
    });
});