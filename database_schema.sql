-- Conversion SQL Server vers MySQL 8.0+
-- Attention : ce script supprime puis recrée la base SAE3.
-- Script MySQL 8.0+
DROP DATABASE IF EXISTS SAE3;
CREATE DATABASE SAE3 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE SAE3;

CREATE TABLE LABORATOIRE(
   idLaboratoire SMALLINT,
   nomLaboratoire VARCHAR(50) NOT NULL,
   PRIMARY KEY(idLaboratoire)
);

CREATE TABLE EQUIPE_RECHERCHE(
   idEquipe SMALLINT,
   NomEquipe VARCHAR(50) NOT NULL,
   idLaboratoire SMALLINT NOT NULL,
   PRIMARY KEY(idEquipe),
   UNIQUE(NomEquipe),
   FOREIGN KEY(idLaboratoire) REFERENCES LABORATOIRE(idLaboratoire)
);

CREATE TABLE UTILISATEUR(
   idUtilisateur SMALLINT,
   nomUtilisateur VARCHAR(25) NOT NULL,
   prenomUtilisateur VARCHAR(25) NOT NULL,
   emailUtilisateur VARCHAR(75) NOT NULL,
   mdpUtilisateur VARCHAR(255) NOT NULL,
   dateNaissance DATE NOT NULL,
   dateCompte DATETIME NOT NULL,
   statutCompte VARCHAR(20) NOT NULL DEFAULT 'actif' CHECK (statutCompte IN ('actif', 'supprimé')),
   genreUtilisateur VARCHAR(10) NOT NULL,
   languePrincipale VARCHAR(20) NOT NULL,
   specificite VARCHAR(100),
   idEquipe SMALLINT NOT NULL,
   PRIMARY KEY(idUtilisateur),
   UNIQUE(emailUtilisateur),
   FOREIGN KEY(idEquipe) REFERENCES EQUIPE_RECHERCHE(idEquipe)

);
 
CREATE TABLE EXPERIMENTATION(
   idExpe SMALLINT,
   nomExpe VARCHAR(100) NOT NULL,
   descExpe TEXT,
   statutExpe VARCHAR(20) NOT NULL,
   dateDebutExpe DATETIME NOT NULL,
   dateFinExpe DATETIME NOT NULL,
   idUtilisateur SMALLINT NOT NULL,
   PRIMARY KEY(idExpe),
   UNIQUE(nomExpe),
   FOREIGN KEY(idUtilisateur) REFERENCES UTILISATEUR(idUtilisateur)
);
 
CREATE TABLE DOSSIER(
   idDossier INT UNSIGNED AUTO_INCREMENT,
   nomDossier VARCHAR(100) NOT NULL,
   idExpe SMALLINT NOT NULL,
   idDossierParent INT UNSIGNED,
   idUtilisateur SMALLINT NOT NULL,
   dateCreation DATETIME NOT NULL,
   PRIMARY KEY(idDossier),
   FOREIGN KEY(idExpe) REFERENCES EXPERIMENTATION(idExpe),
   FOREIGN KEY(idDossierParent) REFERENCES DOSSIER(idDossier),
   FOREIGN KEY(idUtilisateur) REFERENCES UTILISATEUR(idUtilisateur)
);

CREATE TABLE DOCUMENT(
   idDocument INT UNSIGNED AUTO_INCREMENT,
   nomDocument VARCHAR(200) NOT NULL,
   nomFichier VARCHAR(255) NOT NULL,
   typeMime VARCHAR(100) NOT NULL,
   tailleFichier INT UNSIGNED NOT NULL,
   idExpe SMALLINT NOT NULL,
   idUtilisateur SMALLINT NOT NULL,
   idDossier INT UNSIGNED DEFAULT NULL,
   dateAjout DATETIME NOT NULL,
   visiblePourParticipant TINYINT(1) NOT NULL DEFAULT 1,
   PRIMARY KEY(idDocument),
   FOREIGN KEY(idExpe) REFERENCES EXPERIMENTATION(idExpe),
   FOREIGN KEY(idUtilisateur) REFERENCES UTILISATEUR(idUtilisateur),
   FOREIGN KEY(idDossier) REFERENCES DOSSIER(idDossier)
);

CREATE TABLE TAG(
   idTag INT UNSIGNED AUTO_INCREMENT,
   nomTag VARCHAR(50) NOT NULL,
   PRIMARY KEY(idTag),
   UNIQUE(nomTag)
);

CREATE TABLE DOCUMENT_TAG(
   idDocument INT UNSIGNED NOT NULL,
   idTag INT UNSIGNED NOT NULL,
   PRIMARY KEY(idDocument, idTag),
   FOREIGN KEY(idDocument) REFERENCES DOCUMENT(idDocument),
   FOREIGN KEY(idTag) REFERENCES TAG(idTag)
);

CREATE TABLE `ROLE`(
   idRole SMALLINT,
   nomRole VARCHAR(25) NOT NULL,
   PRIMARY KEY(idRole)
);
 
CREATE TABLE SALLE(
   idSalle SMALLINT,
   libelleSalle VARCHAR(50) NOT NULL,
   idLaboratoire SMALLINT NOT NULL,
   PRIMARY KEY(idSalle),
   FOREIGN KEY(idLaboratoire) REFERENCES LABORATOIRE(idLaboratoire)
);
 
CREATE TABLE NOTIFICATION(
   idNotification SMALLINT,
   sujetNotification VARCHAR(100) NOT NULL,
   contenuNotification TEXT NOT NULL,
   dateEnvoi DATETIME NOT NULL,
   estLue TINYINT(1) NOT NULL,
   idUtilisateur SMALLINT NOT NULL,
   idExpe SMALLINT,
   idUtilisateur_1 SMALLINT,
   PRIMARY KEY(idNotification),
   FOREIGN KEY(idUtilisateur) REFERENCES UTILISATEUR(idUtilisateur),
   FOREIGN KEY(idExpe) REFERENCES EXPERIMENTATION(idExpe),
   FOREIGN KEY(idUtilisateur_1) REFERENCES UTILISATEUR(idUtilisateur)
);
 
CREATE TABLE CONSENTEMENT(
   idConsentement SMALLINT,
   dateConsentement DATETIME NOT NULL,
   statutConsentement TINYINT(1) NOT NULL,
   idExpe SMALLINT NOT NULL,
   idUtilisateur SMALLINT NOT NULL,
   PRIMARY KEY(idConsentement),
   FOREIGN KEY(idExpe) REFERENCES EXPERIMENTATION(idExpe),
   FOREIGN KEY(idUtilisateur) REFERENCES UTILISATEUR(idUtilisateur)
);
 
CREATE TABLE LOG(
   idLog SMALLINT,
   adresseIP VARCHAR(45) NOT NULL,
   dateAction DATETIME NOT NULL,
   typeAction VARCHAR(50) NOT NULL,
   detail TEXT,
   idUtilisateur SMALLINT,
   PRIMARY KEY(idLog),
   FOREIGN KEY(idUtilisateur) REFERENCES UTILISATEUR(idUtilisateur)
);
 
CREATE TABLE RESSOURCE(
   idRessource SMALLINT,
   nomRessource VARCHAR(200) NOT NULL,
   typeRessource VARCHAR(50) NOT NULL,
   dateAjoutRessource DATETIME NOT NULL,
   PRIMARY KEY(idRessource)
);
 
CREATE TABLE CRENEAU(
   idCreneau SMALLINT,
   maxParticipantCreneau TINYINT,
   dateDebutCreneau DATETIME NOT NULL,
   dateFinCreneau DATETIME NOT NULL,
   idSalle SMALLINT NOT NULL,
   idExpe SMALLINT NOT NULL,
   PRIMARY KEY(idCreneau),
   FOREIGN KEY(idSalle) REFERENCES SALLE(idSalle),
   FOREIGN KEY(idExpe) REFERENCES EXPERIMENTATION(idExpe)
);
 
CREATE TABLE INSCRIPTION(
   idInscription SMALLINT AUTO_INCREMENT,
   dateInscription DATETIME NOT NULL,
   statutIncription VARCHAR(20) NOT NULL,
   idCreneau SMALLINT NOT NULL,
   idUtilisateur SMALLINT NOT NULL,
   PRIMARY KEY(idInscription),
   FOREIGN KEY(idCreneau) REFERENCES CRENEAU(idCreneau),
   FOREIGN KEY(idUtilisateur) REFERENCES UTILISATEUR(idUtilisateur)
);
 
CREATE TABLE RETRIBUTION(
   idRetribution SMALLINT,
   statutEnvoi TINYINT(1) NOT NULL,
   valeurRetribution DECIMAL(10,2) NOT NULL,
   idInscription SMALLINT NOT NULL,
   PRIMARY KEY(idRetribution),
   UNIQUE(idInscription),
   FOREIGN KEY(idInscription) REFERENCES INSCRIPTION(idInscription)
);
 
CREATE TABLE ETRE(
   idUtilisateur SMALLINT,
   idRole SMALLINT,
   PRIMARY KEY(idUtilisateur, idRole),
   FOREIGN KEY(idUtilisateur) REFERENCES UTILISATEUR(idUtilisateur),
   FOREIGN KEY(idRole) REFERENCES `ROLE`(idRole)
);
 
CREATE TABLE REALISER(
   idExpe SMALLINT,
   idEquipe SMALLINT,
   PRIMARY KEY(idExpe, idEquipe),
   FOREIGN KEY(idExpe) REFERENCES EXPERIMENTATION(idExpe),
   FOREIGN KEY(idEquipe) REFERENCES EQUIPE_RECHERCHE(idEquipe)
);
 
CREATE TABLE UTILISER(
   idExpe SMALLINT,
   idRessource SMALLINT,
   PRIMARY KEY(idExpe, idRessource),
   FOREIGN KEY(idExpe) REFERENCES EXPERIMENTATION(idExpe),
   FOREIGN KEY(idRessource) REFERENCES RESSOURCE(idRessource)
);
 
CREATE TABLE COMPOSER(
   idUtilisateur SMALLINT,
   idEquipe SMALLINT,
   PRIMARY KEY(idUtilisateur, idEquipe),
   FOREIGN KEY(idUtilisateur) REFERENCES UTILISATEUR(idUtilisateur),
   FOREIGN KEY(idEquipe) REFERENCES EQUIPE_RECHERCHE(idEquipe)
);

INSERT INTO LABORATOIRE (idLaboratoire, nomLaboratoire) VALUES
(1,'LIUM'),
(2,'LAUM'),
(3,'ESO'),
(4,'CREN'),
(5,'ARGUM'),
(6,'TEMOS'),
(7,'GAINS'),
(8,'MIP'),
(9,'Laboratoire BioSanté'),
(10,'Laboratoire Matériaux');

INSERT INTO EQUIPE_RECHERCHE (idEquipe, NomEquipe, idLaboratoire) VALUES
(1,'Interaction humain-machine',1),
(2,'Traitement du signal',2),
(3,'Mobilités et territoires',3),
(4,'Apprentissage et cognition',4),
(5,'Économie expérimentale',7),
(6,'Histoire et sociétés',6),
(7,'Analyse linguistique',1),
(8,'Matériaux innovants',10),
(9,'Santé numérique',9),
(10,'Données et modélisation',8);

INSERT INTO UTILISATEUR
(idUtilisateur, nomUtilisateur, prenomUtilisateur, emailUtilisateur, mdpUtilisateur, dateNaissance, dateCompte, statutCompte, genreUtilisateur, languePrincipale, specificite, idEquipe)
VALUES
(1,'Martin','Alice','alice.martin@example.test','DemoHash_A1','2001-03-12','2026-01-05 09:10:00','actif','Femme','Français',NULL, 1),
(2,'Bernard','Lucas','lucas.bernard@example.test','DemoHash_B2','1998-07-22','2026-01-06 10:20:00','actif','Homme','Français',NULL, 2),
(3,'Petit','Chloé','chloe.petit@example.test','DemoHash_C3','2002-11-02','2026-01-07 11:30:00','actif','Femme','Anglais','Lunettes', 5),
(4,'Robert','Hugo','hugo.robert@example.test','DemoHash_D4','1995-05-18','2026-01-08 08:45:00','actif','Homme','Français',NULL, 1),
(5,'Richard','Inès','ines.richard@example.test','DemoHash_E5','2000-09-09','2026-01-09 14:00:00','actif','Femme','Espagnol',NULL, 3),
(6,'Durand','Nathan','nathan.durand@example.test','DemoHash_F6','1999-01-30','2026-01-10 16:15:00','actif','Homme','Français','Daltonisme', 4),
(7,'Dubois','Léa','lea.dubois@example.test','DemoHash_G7','2003-04-14','2026-01-11 12:00:00','actif','Femme','Français',NULL, 2),
(8,'Moreau','Adam','adam.moreau@example.test','DemoHash_H8','1997-12-01','2026-01-12 09:35:00','actif','Homme','Anglais',NULL, 6),
(9,'Laurent','Jade','jade.laurent@example.test','DemoHash_I9','2001-06-26','2026-01-13 13:25:00','supprimé','Femme','Français',NULL, 8),
(10,'Simon','Noah','noah.simon@example.test','DemoHash_J10','1996-08-17','2026-01-14 15:50:00','actif','Homme','Français','Mobilité réduite', 1);

INSERT INTO `ROLE` (idRole, nomRole) VALUES
(1,'Participant'),
(2,'Enseignant-chercheur'),
(3,'Gestionnaire'),
(4,'Responsable d’équipe'),
(5,'Directeur de laboratoire'),
(6,'Administrateur');

INSERT INTO RESSOURCE (idRessource, nomRessource, typeRessource, dateAjoutRessource) VALUES
(1,'Protocole de perception visuelle','Document','2026-01-02 09:00:00'),
(2,'Questionnaire de satisfaction','Questionnaire','2026-01-03 09:00:00'),
(3,'Formulaire de consentement','Document administratif','2026-01-04 09:00:00'),
(4,'Casque EEG modèle A','Matériel','2026-01-05 09:00:00'),
(5,'Capteur de mouvement','Matériel','2026-01-06 09:00:00'),
(6,'Guide d’entretien semi-directif','Document','2026-01-07 09:00:00'),
(7,'Questionnaire linguistique','Questionnaire','2026-01-08 09:00:00'),
(8,'Caméra haute définition','Matériel','2026-01-09 09:00:00'),
(9,'Notice de sécurité laboratoire','Document administratif','2026-01-10 09:00:00'),
(10,'Échelle de mesure cognitive','Questionnaire','2026-01-11 09:00:00');

INSERT INTO SALLE (idSalle, libelleSalle, idLaboratoire) VALUES
(1,'Salle d’expérimentation A',1),
(2,'Salle d’observation',1),
(3,'Salle acoustique 1',2),
(4,'Salle acoustique 2',2),
(5,'Salle entretien',3),
(6,'Salle tests cognitifs',4),
(7,'Salle informatique',5),
(8,'Salle EEG',6),
(9,'Salle polyvalente',7),
(10,'Salle matériel',8);

INSERT INTO EXPERIMENTATION
(idExpe, nomExpe, descExpe, statutExpe, dateDebutExpe, dateFinExpe, idUtilisateur)
VALUES
(1,'Étude de perception visuelle','Évaluation de la perception de contrastes sur écran.','En cours','2026-11-01 09:00:00','2026-12-15 18:00:00',2),
(2,'Analyse de la compréhension orale','Étude de compréhension de consignes audio.','En cours','2026-11-03 09:00:00','2026-12-20 18:00:00',4),
(3,'Étude de mobilité quotidienne','Questionnaire et entretien sur les déplacements.','En cours','2026-11-05 09:00:00','2027-01-15 18:00:00',2),
(4,'Mémoire et attention','Mesure de performances sur tâches cognitives.','En cours','2026-11-08 09:00:00','2027-01-20 18:00:00',8),
(5,'Perception de sons complexes','Tests d’écoute dans une salle acoustique.','En pause','2026-11-10 09:00:00','2027-02-10 18:00:00',4),
(6,'Choix économiques','Étude de décisions dans des scénarios simulés.','En cours','2026-11-12 09:00:00','2027-02-15 18:00:00',10),
(7,'Analyse de récits','Étude linguistique de récits courts.','En cours','2026-11-15 09:00:00','2027-02-20 18:00:00',2),
(8,'Interaction avec une interface','Évaluation de l’ergonomie d’une interface web.','En cours','2026-11-18 09:00:00','2027-03-01 18:00:00',8),
(9,'Mesure de mouvements','Étude des gestes lors d’une activité contrôlée.','Terminée','2026-09-01 09:00:00','2026-10-01 18:00:00',4),
(10,'Questionnaire sur le sommeil','Enquête sur les habitudes de sommeil.','Archivée','2026-08-01 09:00:00','2026-09-01 18:00:00',10);

INSERT INTO NOTIFICATION
(idNotification, sujetNotification, contenuNotification, dateEnvoi, estLue, idUtilisateur, idExpe, idUtilisateur_1)
VALUES
(1,'Inscription reçue','Votre demande d’inscription a été enregistrée.','2026-10-01 09:00:00',0,1,1,2),
(2,'Inscription acceptée','Votre inscription a été acceptée.','2026-10-01 10:00:00',1,3,2,4),
(3,'Changement de créneau','Un créneau a été modifié.','2026-10-02 11:00:00',0,5,3,2),
(4,'Rappel expérimentation','Votre session approche.','2026-10-03 12:00:00',0,7,4,8),
(5,'Nouvelle information','Consultez les consignes avant la session.','2026-10-04 13:00:00',1,9,5,4),
(6,'Inscription refusée','Votre demande n’a pas été retenue.','2026-10-05 14:00:00',1,1,6,10),
(7,'Consentement requis','Veuillez consulter le formulaire de consentement.','2026-10-06 15:00:00',0,3,7,2),
(8,'Session confirmée','Votre participation est confirmée.','2026-10-07 16:00:00',1,5,8,8),
(9,'Expérimentation terminée','Merci pour votre participation.','2026-10-08 17:00:00',0,7,9,4),
(10,'Nouvelle expérimentation','Une nouvelle étude est disponible.','2026-10-09 18:00:00',0,9,10,10);

INSERT INTO CONSENTEMENT (idConsentement, dateConsentement, statutConsentement, idExpe, idUtilisateur) VALUES
(1,'2026-09-20 09:00:00',1,1,1),
(2,'2026-09-21 09:00:00',1,2,3),
(3,'2026-09-22 09:00:00',0,3,5),
(4,'2026-09-23 09:00:00',1,4,7),
(5,'2026-09-24 09:00:00',1,5,9),
(6,'2026-09-25 09:00:00',0,6,1),
(7,'2026-09-26 09:00:00',1,7,3),
(8,'2026-09-27 09:00:00',1,8,5),
(9,'2026-09-28 09:00:00',1,9,7),
(10,'2026-09-29 09:00:00',1,10,9);

INSERT INTO LOG (idLog, adresseIP, dateAction, typeAction, detail, idUtilisateur) VALUES
(1,'192.0.2.1','2026-10-01 08:00:00','Connexion','Connexion réussie',1),
(2,'192.0.2.2','2026-10-01 08:10:00','Erreur','Échec de connexion',2),
(3,'192.0.2.3','2026-10-01 08:20:00','Création','Création d’une expérimentation',3),
(4,'192.0.2.4','2026-10-01 08:30:00','Modification','Modification d’un profil',4),
(5,'192.0.2.5','2026-10-01 08:40:00','Déconnexion','Déconnexion réussie',5),
(6,'192.0.2.6','2026-10-01 08:50:00','Inscription','Inscription à un créneau',6),
(7,'192.0.2.7','2026-10-01 09:00:00','Consentement','Consentement enregistré',7),
(8,'192.0.2.8','2026-10-01 09:10:00','Consultation','Consultation d’une ressource',8),
(9,'192.0.2.9','2026-10-01 09:20:00','Erreur','Ressource introuvable',9),
(10,'192.0.2.10','2026-10-01 09:30:00','Suppression','Compte marqué comme supprimé',10);

INSERT INTO CRENEAU (idCreneau, maxParticipantCreneau, dateDebutCreneau, dateFinCreneau, idSalle, idExpe) VALUES
(1,10,'2026-11-02 09:00:00','2026-11-02 10:00:00',1,1),
(2,10,'2026-11-04 10:00:00','2026-11-04 11:00:00',2,2),
(3,12,'2026-11-06 09:00:00','2026-11-06 10:30:00',5,3),
(4,8,'2026-11-09 14:00:00','2026-11-09 15:00:00',6,4),
(5,6,'2026-11-11 10:00:00','2026-11-11 11:00:00',3,5),
(6,15,'2026-11-13 13:00:00','2026-11-13 14:00:00',7,6),
(7,10,'2026-11-16 09:00:00','2026-11-16 10:00:00',1,7),
(8,10,'2026-11-19 15:00:00','2026-11-19 16:00:00',8,8),
(9,8,'2026-09-15 09:00:00','2026-09-15 10:00:00',9,9),
(10,12,'2026-08-15 09:00:00','2026-08-15 10:00:00',10,10);

INSERT INTO INSCRIPTION (dateInscription, statutIncription, idCreneau, idUtilisateur) VALUES
('2026-09-25 10:09:00','Acceptée',1,1),
('2026-09-26 09:36:00','Acceptée',2,3),
('2026-09-26 15:59:00','En attente',3,5),
('2026-09-28 14:42:00','Refusée',4,7),
('2026-09-28 18:08:00','Acceptée',5,9),
('2026-09-29 11:02:00','En attente',6,2),
('2026-10-01 10:05:00','Acceptée',7,4),
('2026-10-01 09:30:00','Acceptée',8,6),
('2026-10-03 10:28:00','Refusée',9,8);

INSERT INTO RETRIBUTION (idRetribution, statutEnvoi, valeurRetribution, idInscription) VALUES
(1,1,15.00,1),
(2,1,20.00,2),
(3,0,0.00,3),
(4,0,10.00,4),
(5,1,15.00,5),
(6,0,25.00,6),
(7,1,10.00,7),
(8,0,20.00,8),
(9,1,15.00,9);

INSERT INTO ETRE (idUtilisateur, idRole) VALUES
(1,1),(2,2),(3,1),(4,2),(5,1),(6,3),(7,1),(8,2),(9,1),(10,6);
INSERT INTO REALISER (idExpe, idEquipe) VALUES
(1,1),(2,7),(3,3),(4,4),(5,2),(6,5),(7,6),(8,1),(9,9),(10,10);
INSERT INTO UTILISER (idExpe, idRessource) VALUES
(1,1),(1,2),(2,7),(3,6),(4,10),(5,4),(6,2),(7,6),(8,8),(9,5);
INSERT INTO COMPOSER (idUtilisateur, idEquipe) VALUES
(2,1),(4,2),(8,3),(10,4),(6,5),(2,7),(4,6),(8,8),(10,9),(6,10);
