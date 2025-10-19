create database atividade;
use atividade;

create table produtos(
id int primary key auto_increment not null,
nome varchar (80) not null,
preco float not null,
quantidade int not null,
categoria varchar (80) not null
);