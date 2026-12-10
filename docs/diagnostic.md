# Procédure de diagnostic

Ordre de vérification d'un service qui « ne marche pas », sans accès console, uniquement à distance.

1. Reproduire depuis un client et noter le message exact, avec les mots de l'utilisateur.
2. Le nom : `nslookup nom` ou `dig nom`. Le bon serveur répond-il, avec la bonne adresse ?
3. La machine : `ping`. Sinon, essayer par l'adresse IP pour isoler le DNS.
4. Le port : `nc -vz hote PORT` ou `Test-NetConnection`. Une attente sans fin indique un filtrage (le paquet est ignoré) ; un refus immédiat indique que rien n'écoute.
5. Le service : `systemctl status NOM` et `ss -tlnp`.
6. Les journaux : `journalctl -u NOM`, journaux Apache, Samba, authentification.
7. La configuration : `named-checkconf`, `named-checkzone`, `apache2ctl configtest`, `testparm`, `sshd -t`. Une configuration valide peut quand même être fausse : la comparer au plan.
8. Les droits et les comptes : `namei -l CHEMIN`, `id UTILISATEUR`, `getent group`, `passwd -S`.
9. Le pare-feu : `sudo ufw status numbered`, comparé à la matrice des flux.
10. La base : état de MariaDB, `SHOW GRANTS`, test avec l'utilisateur applicatif.

Après chaque correction, retester depuis un client et refaire le test complet du service : une panne peut en masquer une autre.

## Fiche de panne

| Rubrique | Contenu |
|---|---|
| Symptôme | Ce que voit l'utilisateur, en ses mots |
| Hypothèses | Au moins deux causes possibles, classées |
| Diagnostic | Commandes et journaux consultés, et ce qu'ils montrent |
| Cause | La cause réelle, prouvée |
| Correction | Ce qui a été changé |
| Vérification | La preuve, depuis un client, que le service est rétabli |
| Prévention | Comment éviter ou détecter plus tôt cette panne |
