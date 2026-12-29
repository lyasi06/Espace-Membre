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
describe Users;
show tables;

insert into Users (nom, Prenom, email, password, formation_id)
values ('Martin', 'Léa', 'lea.martin@example.com', '$2y$12$qNFL8RhObzYm5yaq/raHtequJ1isifMI8hlK02770GJ5KFdurrcva', 1),
('Bernard', 'Hugo', 'hugo.bernard@example.com', '$2y$12$qNFL8RhObzYm5yaq/raHtequJ1isifMI8hlK02770GJ5KFdurrcva', 1),
('Laurent', 'Emma', 'emma.laurent@example.com', '$2y$12$qNFL8RhObzYm5yaq/raHtequJ1isifMI8hlK02770GJ5KFdurrcva', 2),
('Moreau', 'Lucas', 'lucas.moreau@example.com', '$2y$12$qNFL8RhObzYm5yaq/raHtequJ1isifMI8hlK02770GJ5KFdurrcva', 1),
('Petit', 'Chloé', 'chloe.petit@example.com', '$2y$12$qNFL8RhObzYm5yaq/raHtequJ1isifMI8hlK02770GJ5KFdurrcva', 3),
('Roux', 'Nathan', 'nathan.roux@example.com', '$2y$12$qNFL8RhObzYm5yaq/raHtequJ1isifMI8hlK02770GJ5KFdurrcva', 2);

INSERT INTO Formation (nom_form) VALUES
('Développement web'),
('Design graphique'),
('Data'),
('Cybersécurité');

select * from Users;