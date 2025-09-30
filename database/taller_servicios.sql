use taller_servicios;
create table cliente (
id_cliente int auto_increment primary key ,
nombre varchar(50)not null,
apellido varchar(50)not null,
telefono varchar(20),
email varchar(100),
direccion varchar(150)
);

create table tecnico (
id_tecnico int auto_increment primary key,
nombre varchar(50) not null,
apellido varchar(50) not null,
especialidad varchar(100),
telefono varchar(20),
email varchar(100)
);

create table marca (
id_marca int auto_increment primary key,
nombre_marca varchar(50) not null
);

create table equipo (
id_equipo int auto_increment primary key,
tipo_equipo enum('laptop', 'smarphone', 'pc', 'impresora','otro'),
modelo varchar(100),
id_marca int,
foreign key (id_marca) references marca(id_marca)
);

create table servicio (
id_servicio int auto_increment primary key,
id_cliente int not null,
id_equipo int not null,
id_tecnico int,
fecha_recepcion date not null,
problema_reportado text,
diagnostico text,
solucion text,
estado enum('recibido', 'reparando', 'finalizado', 'entregado') default 'recibido',
fecha_entrega date,
foreign key (id_cliente) references cliente(id_cliente),
foreign key (id_tecnico) references tecnico(id_tecnico),
foreign key (id_equipo) references equipo(id_equipo)
);