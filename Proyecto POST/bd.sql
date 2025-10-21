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