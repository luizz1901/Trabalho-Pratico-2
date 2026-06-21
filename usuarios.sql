create database usuarios;
use usuarios;

create table tbusuarios (
    id int AUTO_INCREMENT primary key,
    nome varchar(100),
    senha varchar(100),
    foto varchar(100)
);