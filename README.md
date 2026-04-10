Documentación del Proyecto: Sistema de Gestión de Empleados
A continuación se presentan las respuestas a las preguntas planteadas sobre la implementación del sistema:

1. ¿De qué forma manejaste el login de usuarios? Explica con tus palabras por qué en tu página funciona de esa forma.
El login se gestiona mediante Sesiones de PHP (session_start()). Cuando el usuario envía sus credenciales, el sistema realiza una consulta a la base de datos utilizando sentencias preparadas para validar si el usuario existe y la contraseña es correcta.

¿Por qué funciona así?
Funciona de esta manera porque el protocolo HTTP es "stateless" (sin estado); es decir, el servidor olvida quién eres en cuanto cambias de página. Al crear una sesión, el servidor guarda una "llave" (ID de sesión) que identifica al usuario mientras navega, permitiendo que el panel de control permanezca privado sin pedir la contraseña en cada clic.

2. ¿Por qué es necesario para las aplicaciones web utilizar bases de datos en lugar de variables?
La diferencia fundamental es la persistencia.

Variables: Viven en la memoria RAM. Si el servidor se apaga, se reinicia o simplemente el script termina su ejecución, los datos desaparecen.

Bases de Datos: Los datos se escriben físicamente en el disco duro. Esto garantiza que la información de los usuarios y empleados esté disponible de forma permanente, sin importar cuántas veces se detenga el servidor o el navegador. Además, permiten manejar miles de registros de forma organizada, algo imposible de hacer solo con variables.

3. ¿En qué casos sería mejor utilizar bases de datos para su solución y en cuáles utilizar otro tipo de datos temporales como cookies o sesiones?
Bases de Datos: Se deben usar para información crítica, estructural o permanente. Ejemplos: cuentas de usuario, registros históricos de ventas o la lista de empleados de este proyecto.

Cookies o Sesiones: Se deben usar para información contextual o de estado temporal.

Sesiones: Para la seguridad del login (datos que el usuario no debe poder manipular).

Cookies: Para preferencias del cliente que no comprometen la seguridad, como el idioma elegido, el modo oscuro o recordar el nombre de usuario para la próxima visita.

4. Descripción de tablas y tipos de datos
A continuación se detallan las tablas creadas en MySQL y la justificación de sus campos:

Campo,Tipo de Dato,Justificación
id,INT (Auto_Increment),Identificador único numérico para diferenciar usuarios aunque tengan el mismo nombre.
usuario,VARCHAR(50),Cadena de texto variable. Optimiza espacio al solo ocupar los caracteres usados (máx. 50).
password,VARCHAR(255),Longitud extensa para permitir el almacenamiento de contraseñas encriptadas (hashes) en el futuro.

Campo,Tipo de Dato,Justificación
id,INT (Auto_Increment),Clave primaria para indexar y buscar registros rápidamente.
nombre,VARCHAR(100),Espacio suficiente para nombres y apellidos completos.
puesto,VARCHAR(100),Texto variable para la descripción del cargo.
salario,"DECIMAL(10,2)","Crucial: A diferencia del tipo FLOAT, el DECIMAL evita errores de redondeo, asegurando que los centavos de los sueldos se calculen con precisión matemática."
