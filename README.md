# SmartTech : infrastructure de services réseau et application de suivi de tickets

> Projet pédagogique réalisé en binôme dans le cadre du TP intégrateur « Services réseaux et application Web » (Licence 2 Ingénierie Informatique, Polytech Diamniadio, Université Amadou Mahtar MBOW). **SmartTech est une PME fictive** : le scénario est celui du sujet de TP.

## Contexte

SmartTech ouvre son agence de Diamniadio (25 personnes) sans aucun service informatique. Le cahier des charges ne donne que des besoins métier et des critères de recette observables. Règle d'or : un service n'est validé que s'il est démontré depuis un poste client, par son nom DNS, jamais par une adresse IP.

## Architecture

![Architecture de l'infrastructure SmartTech](docs/architecture.png)

Trois machines sur un réseau privé hôte (host-only) VirtualBox isolé, `192.168.107.0/24`, domaine `polytech.local` :

| Machine | Rôle | Adresse |
|---|---|---|
| `srv` | Ubuntu Server 24.04, sans interface graphique, héberge tous les services | 192.168.107.10 |
| `cli-lin` | Poste Linux (Ubuntu Desktop) | 192.168.107.21 |
| `cli-win` | Poste Windows | 192.168.107.22 |

## Services déployés sur `srv`

| Service | Logiciel | Points clés |
|---|---|---|
| DNS | BIND9 | Zones directe et inverse, services en CNAME de `srv`, transfert de zone refusé, récursion limitée au réseau de l'agence |
| SSH | OpenSSH | Clés uniquement, root interdit, deux comptes administrateurs, bannière légale |
| Bureau à distance | TigerVNC, noVNC, xrdp | VNC jamais exposé (tunnel SSH ou passerelle locale), noVNC derrière Apache, RDP |
| Transfert de fichiers | vsftpd | Dépôt d'un cabinet externe : compte enfermé, sans suppression, puis chiffré en FTPS |
| Web | Apache2 | Hôtes virtuels par nom, site par défaut qui refuse tout, page 404 personnalisée, listage interdit |
| Base de données | MariaDB | Moindre privilège, aucun accès root distant, sauvegarde et restauration vérifiées |
| Partages | Samba | Un partage par service, même dossier que le dépôt FTP, aucun accès invité |
| Pare-feu | UFW | Refus par défaut en entrée, chaque ouverture justifiée (voir la [matrice des flux](docs/matrice-des-flux.md)) |

## Application de suivi de tickets

Application PHP de suivi des tickets d'incident, avec leur prise en charge par des techniciens.

- Création, consultation, modification, suppression et recherche de tickets ; gestion des techniciens.
- Relation entre tables gérée dans l'interface (liste déroulante, affichage du nom lié).
- Requêtes SQL toutes préparées (PDO), sorties échappées, jeton CSRF sur les formulaires.
- Aucune modification de données par une requête `GET` ; redirection après `POST` (pas de doublon à l'actualisation).
- Codes d'état HTTP exacts : 404, 405, 409, 422.
- Suppression d'un enregistrement référencé refusée proprement, avec un message clair.

### Structure du dépôt

```
public/             pages accessibles (seul dossier exposé par Apache)
inc/                connexion à la base et fonctions communes
db/                 scripts de création et de remplissage de la base
docs/               architecture, matrice des flux, procédure de diagnostic
config.sample.php   modèle de configuration (le vrai config.php n'est pas versionné)
LISEZMOI.md         installation de l'application
```

## Documentation

- [Matrice des flux et pare-feu](docs/matrice-des-flux.md)
- [Procédure de diagnostic et fiche de panne](docs/diagnostic.md)

## Ce que ce dépôt contient, et ce qu'il ne contient pas

Il publie le code de l'application et la documentation. Les fichiers de configuration des services, les mots de passe, les captures réseau et les clés ne sont pas publiés.

## Limites et pistes d'amélioration

L'intranet et l'application sont en HTTP simple, le certificat FTPS est auto-signé, SMB et MariaDB ne sont pas chiffrés, et les sauvegardes sont manuelles. Pistes : HTTPS avec une autorité de certification interne, chiffrement SMB et TLS pour MariaDB, fail2ban, sauvegardes planifiées hors du serveur, supervision.

## Auteurs

Madiou Sarr et [Mouhamadou Mourtalla Souvaré](https://github.com/souvaremourtada-boop).

---

## English summary

Hands-on project: building the complete IT services of a fictional small company on a headless Ubuntu Server 24.04 (DNS with BIND9, key-only SSH, VNC/noVNC/RDP remote desktop, FTPS, Apache virtual hosts, MariaDB, Samba, default-deny firewall) together with a PHP ticket-tracking application (prepared statements, CSRF protection, exact HTTP status codes). Every service was proven from a client machine by name and checked with packet captures.
