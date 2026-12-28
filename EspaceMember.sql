create database espaceMember;
use espaceMember;

create table Users
(
    id            int auto_increment primary key,
    Nom           varchar(50)  not null,
    Prenom        varchar(60)  not null,
    email         varchar(100) not null unique,
    password      varchar(255),
    formation_id  int,
    date DATETIME DEFAULT current_timestamp,

    FOREIGN KEY (formation_id) references Formation(id)
);

create table Formation(
    id int auto_increment primary key,
    nom_form varchar(70) not null
);

create table Connexion (
    id int auto_increment primary key,
    user_id int,
    historique timestamp,

    FOREIGN KEY (user_id) references Users(id)
);



