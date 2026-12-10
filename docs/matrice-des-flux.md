# Matrice des flux et pare-feu

Le pare-feu UFW de `srv` refuse tout en entrée par défaut. Chaque ouverture est limitée au réseau de l'agence (`192.168.107.0/24`), sauf MariaDB, limité à une seule adresse.

| Port | Protocole | Source autorisée | Service |
|---|---|---|---|
| 22 | TCP | 192.168.107.0/24 | SSH |
| 53 | TCP et UDP | 192.168.107.0/24 | DNS |
| 80 | TCP | 192.168.107.0/24 | Apache (intranet, application, noVNC) |
| 3389 | TCP | 192.168.107.0/24 | RDP |
| 21 | TCP | 192.168.107.0/24 | FTP et FTPS (contrôle) |
| 40000 à 40010 | TCP | 192.168.107.0/24 | FTP et FTPS, plage passive |
| 445 | TCP | 192.168.107.0/24 | SMB |
| 3306 | TCP | 192.168.107.21 | MariaDB |

Les ports 5901 (VNC) et 6080 (websockify) n'écoutent que sur `127.0.0.1` : ils ne sont ouverts à aucun client.

## Flux par service

| Service | Logiciel | Port(s) | Transport | Nom DNS | Chiffré ? |
|---|---|---|---|---|---|
| DNS | BIND9 | 53 | UDP (et TCP) | srv | Non |
| SSH | OpenSSH | 22 | TCP | srv | Oui |
| VNC | TigerVNC | 5901 (127.0.0.1) | TCP | srv, via tunnel SSH | Par le tunnel SSH |
| noVNC | websockify derrière Apache | 80 (6080 en local) | TCP | bureau | Non (HTTP) |
| RDP | xrdp | 3389 | TCP | srv | Oui (TLS) |
| FTP, FTPS | vsftpd | 21 et 40000-40010 | TCP | ftp | Non en phase 1, oui en phase 2 |
| HTTP | Apache2 | 80 | TCP | www, intranet, app | Non |
| MariaDB | MariaDB 10.11 | 3306 | TCP | srv | Non |
| SMB | Samba | 445 | TCP | fichiers | Non (observé) |
