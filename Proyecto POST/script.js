window.addEventListener("DOMContentLoaded", () => {
  const btnFormulario = document.getElementById("btn_form");

  btnFormulario.addEventListener("click", (e) => {
    e.preventDefault();
    alert("boton clickeado");

    const nombre = document.getElementById("nombre").value.trim();
    const razonSocial = document.getElementById("razonSocial").value.trim();
    const email = document.getElementById("email").value.trim();
    const telefono = document.getElementById("telefono").value.trim();
    const producto = document.getElementById("tipoProducto").value;

    if (!nombre || !razonSocial || !email || !telefono || !producto) {
      alert("⚠️ Todos los campos son obligatorios.");
      return;
    }

    // Validar formato de email
    if (!email.includes("@") || !email.includes(".")) {
      alert("⚠️ Ingresa un correo válido.");
      return;
    }

    if (telefono.length !== 8) {
      alert("⚠️ El campo 'telefono' debe tener 8 dígitos y ser numérico.");
      return;
    }

    // Si todos los campos son válidos, enviar datos al servidor
    const datos = {
      nombre,
      razonSocial,
      email,
      telefono,
      producto,
    };

    fetch("http://localhost/Proyecto+POST/Proyecto%20POST/api/Registrar.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(datos),
    })
      .then((res) => {
        if (!res.ok) {
          throw new Error("Error en la respuesta del servidor");
        }
        return res.json();
      })
      .then((data) => {
        if (data.estado === "ok") {
          alert("✅ " + data.mensaje);
        } else {
          alert("⚠️ " + data.mensaje);
        }
      })
      .catch((error) => {
        alert("❌ Error de conexión con el servidor.");
        console.error("Error:", error);
      });
  });
});
