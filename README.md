# Registro de Proveedores
| **PHP** | **JavaScript** | **HTML** | **CSS** | **Bootstrap** | **SQL** | **API Rest** |
Documentación del proyecto local de registro de proveedores.
***
1. #### *Obtención de datos del formulario* 
 - ##### Formulario FrontEnd (JavaScript)*
   Se obtiene el id de los elementos html para almacenar su valor (sin espacios en blanco) en las constantes `nombre`, `razonSocial`, `email`, `telefono`, `producto`.
``` javascript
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
```
- ##### Formulario BackEnd (PHP)
  Obtego el cuerpo del envío de datos desde el **frontend**  con `file_get_contents("php://input")` y decodifico el cuerpo de la petición obtenida con `json_decode($body, true)` parseandola a arreglo asociativo.
``` php
// Lee el cuerpo de la solicitud (request) en formato JSON
$body = file_get_contents("php://input");
// Decodifica el JSON recibido a un array asociativo de PHP
$data = json_decode($body, true);  
```

***
2. #### Verificaciónes antes y despues del la petición  
- #### FrontEnd (JavaScript)
   Verficio en el **frontend** que los valores *no sean vacío*,
   que el email incluya la *sintaxis correcta* y que el telefono contenga 8 caracteres.

``` javascript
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
```

- #### BacktEnd (PHP)
  Verificaciónes del backend . 
``` php
# Verificar que todos los campos requeridos estén presentes
$requeridos = ["nombre", "razonSocial", "email", "telefono", "producto"];
foreach ($requeridos as $field) {
    if (!isset($data[$field])) {
        http_response_code(400);
        echo json_encode(["mensaje" => "Campo '$field' es requerido"]);
        return;
    }
}
# verificar que no estén vacíos
if (
    empty($data['nombre']) ||
    empty($data['razonSocial']) ||
    empty($data['email']) ||
    empty($data['telefono']) ||
    empty($data['producto'])
) {
    // Si algún campo está vacío, responde con código 400 (Bad Request)
    http_response_code(400);
    // Devuelve un mensaje de error en formato JSON
    echo json_encode(["estado" => "error", "mensaje" => "Todos los campos son obligatorios."]);
    // Termina la ejecución del script
    exit;
}

// Valida que el campo 'email' tenga un formato de correo electrónico válido
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    // Si el formato no es válido, responde con código 400
    http_response_code(400);
    // Devuelve un mensaje de error en formato JSON
    echo json_encode(["estado" => "error", "mensaje" => "El formato del correo no es válido."]);
    // Termina la ejecución del script
    exit;
}

// Validar tipo de datos
if (!is_numeric($data["telefono"])) {
    http_response_code(400);
    echo json_encode(["mensaje" => "Campo 'telefono' debe ser numérico"]);
    return;
}

if (strlen($data["telefono"]) !== 8) {
    http_response_code(400);
    echo json_encode(["mensaje" => "Campo 'telefono' debe tener 8 dígitos"]);
    return;
}

if ($data["producto"] != "materia_prima" && $data["producto"] != "insumos" && $data["producto"] != "equipamiento" && $data["producto"] != "servicios" && $data["producto"] != "tecnologia" && $data["producto"] != "logistica" && $data["producto"] != "otros") {
    http_response_code(400);
    echo json_encode(["mensaje" => "Campo 'producto' inválido"]);
    return;
}
```
   ***

3. #### API
   
  - ##### **FrontEnd (JavaScript)**
    Envío de datos con `Fetch` al servidor 
``` javascript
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
```

   - ##### **BackeEnd (PHP)**
     Obtención de datos desde el servidor:


``` php
# obtenemos los datos ya sanitizados
$nombre = $data["nombre"];
$razonSocial = $data["razonSocial"];
$email = $data["email"];
$telefono = intval($data["telefono"]);
$producto = $data["producto"];

# Realizamos la consulta 
try {
    //code...
    $resultado = $conexion->insertarProveedor($nombre, $razonSocial, $email, $telefono, $producto);
    if ($resultado) {
        http_response_code(201);
        echo json_encode($resultado);
    } else {
        http_response_code(500);
        echo json_encode(["mensaje" => "Error al registrar proveedor"]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["mensaje" => "Error en el servidor", "error" => $e->getMessage()]);
}

```
***
4. #### Base de Datos
   
   - #### **Registro**
     Registro en la base de datos del formulario de la tabla `registroEmpresas` :

   ![registro_BD](./Proyecto%20POST/images/ingreso_en_la_BD.png)
 
   - #### **SQL**
    Progrmación en `SQL` de la Base de Datos
``` sql
CREATE DATABASE IF NOT EXISTS sistema_empresarial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sistema_empresarial;

create table registroEmpresas(
id int key auto_increment,
nombreProveedor varchar(90) not null,
razonSocial varchar(90) not null unique,
email varchar(60) not null unique,
telefono int not null unique,
producto enum("Materia Prima","Insumos","Equipamiento","Servicios","Tecnología","Logística","Otros") not null
);
# consultar tabla
SELECT * FROM registroEmpresas;
# inertar datos
insert into registroEmpresas(nombreProveedor,razonSocial,email,telefono, producto) values("Elian","Lexus corp.", "cosete@gmail.com", 22119288 , "Insumos");
```