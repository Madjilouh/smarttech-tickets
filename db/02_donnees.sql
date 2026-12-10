USE gestion_g7;
INSERT INTO technicien (nom, email, specialite) VALUES
 ('Awa Diop','awa.diop@smarttech.sn','Réseau'),
 ('Moussa Ndiaye','moussa.ndiaye@smarttech.sn','Poste de travail'),
 ('Fatou Sow','fatou.sow@smarttech.sn','Messagerie'),
 ('Ibrahima Fall','ibrahima.fall@smarttech.sn','Sécurité');
INSERT INTO ticket (titre, description, priorite, statut, technicien_id) VALUES
 ('Imprimante hors ligne','Imprimante du 2e étage injoignable','moyenne','ouvert',2),
 ('Wi-Fi instable en salle de réunion','Coupures toutes les 10 minutes','haute','en_cours',1),
 ('Mot de passe oublié','Compte compta2 verrouillé','basse','resolu',3),
 ('Écran noir au démarrage','PC de la réception','haute','ouvert',2),
 ('Accès partage Comptabilité refusé','Erreur 0x80070035','haute','en_cours',1),
 ('Mise à jour antivirus échouée','Poste direction','moyenne','ouvert',4),
 ('Courriel non reçu du cabinet','Pièces jointes volumineuses','moyenne','resolu',3),
 ('Câble réseau défectueux','Bureau 12','basse','clos',1),
 ('Lenteur du poste de dg','Disque à 100 %','haute','en_cours',2),
 ('Demande de nouveau compte','Stagiaire technique','basse','ouvert',NULL),
 ('Sauvegarde nocturne en erreur','Journal plein','critique','en_cours',4),
 ('VPN indisponible','Télétravail impossible','haute','ouvert',1),
 ('Souris sans fil HS','Remplacement','basse','clos',2),
 ('Certificat expiré','Site intranet','haute','resolu',4),
 ('Téléphone IP muet','Poste 204','moyenne','ouvert',NULL),
 ('Projecteur salle B','Pas de signal HDMI','basse','en_cours',2),
 ('Disque presque plein','Serveur de fichiers','critique','ouvert',1);
