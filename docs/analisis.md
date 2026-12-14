## 1. Descripció de l'aplicació
**Extagram** és una aplicació web desenvolupada en PHP que permet als usuaris publicar missatges de text acompanyats opcionalment d'una fotografia i visualitzar el mur de publicacions en temps real. L'objectiu del projecte és evolucionar d'un desplegament monolític en una única màquina virtual (Sprint 1) cap a una arquitectura desacoblada de microserveis amb contenidors Docker que garanteixi l'alta disponibilitat i l'escalabilitat (Sprints 2 i 3).

---

## 2. Arquitectura dels 7 servidors
Per assolir la segregació de serveis i la tolerància a fallades, la plataforma final es divideix en set nodes interconnectats mitjançant una xarxa interna tipus `bridge`:

| Servidor | Tecnologia / Imatge | Funció principal dins l'arquitectura |
| :--- | :--- | :--- |
| **S1** | `nginx:alpine` | **Proxy invers i balancejador de càrrega.** Rep totes les peticions externes del navegador, balanceja el trànsit d'`extagram.php` entre S2 i S3, redirigeix les pujades (`upload.php`) cap a S4 i enruta les peticions d'estàtics i imatges cap a S6 i S5. |
| **S2** | `php:fpm` | **Servidor d'aplicació (Node 1).** Executa el codi dinàmic d'`extagram.php` i consulta els posts a la base de dades S7. |
| **S3** | `php:fpm` | **Servidor d'aplicació (Node 2).** Rèplica redundant d'S2 per garantir la continuïtat del servei si un dels dos nodes cau. |
| **S4** | `php:fpm` | **Gestor de pujades.** Executa `upload.php`, registra el post a S7 i desa les imatges pujades al directori compartit `/uploads`. |
| **S5** | `nginx:alpine` | **Servidor d'imatges (`storage.extagram.itb`).** Serveix de forma estàtica les fotografies emmagatzemades al volum compartit `/uploads`. |
| **S6** | `nginx:alpine` | **Servidor de recursos estàtics (`static.extagram.itb`).** Lliura el full d'estils (`style.css`) i la icona de previsualització (`preview.svg`). |
| **S7** | `mysql` | **Base de dades (`db.extagram.itb`).** Emmagatzema la taula `posts` (text i identificador de la imatge) amb persistència de dades. |

---
## 3. Tecnologies emprades
* **NGINX:** Actua tant de servidor web d'alt rendiment per a contingut estàtic (S5, S6) com de proxy invers i balancejador de càrrega (S1).
* **PHP-FPM:** Processador FastCGI per executar els scripts `extagram.php` i `upload.php` de forma separada al servidor web, amb l'extensió `mysqli` habilitada.
* **MySQL:** Sistema gestor de bases de dades relacionals encarregat de desar el text de les publicacions i la referència als fitxers d'imatge.
* **Docker i Docker Compose:** Eines de contenidorització i orquestració que permeten aïllar cada servei, definir la xarxa interna i compartir volums persistents (`/uploads` i dades de MySQL).
* **Git / GitHub i ProofHub:** Control de versions col·laboratiu amb autenticació SSH i gestió àgil de tasques per sprints.

---
## 4. Planificació i repartiment de tasques

| Sprint | Objectiu principal | Tasques Oriol (Web i Infraestructura) | Tasques Jordi (BBDD, Codi i Orquestració) | Tasques conjuntes |
| :--- | :--- | :--- | :--- | :--- |
| **Sprint 1** | Desplegament monolític funcional en una VM Ubuntu Server | Instal·lació i configuració de NGINX + PHP-FPM, permisos de `uploads/`, `/etc/hosts` i proves funcionals. | Instal·lació de MySQL, càrrega de l'SQL inicial, revisió del codi PHP, repositori GitHub i claus SSH. | Configuració de la VM a IsardVDI, anàlisi del projecte, ProofHub i actes. |
| **Sprint 2** | Segregació de l'aplicació en 7 contenidors Docker | Configuració de `nginx.conf` per a S1 (proxy i balanceig), S5 i S6, i enrutament per `server_name`. | `Dockerfile` de PHP-FPM amb `mysqli`, inicialització automàtica d'S7 i orquestració amb `docker-compose.yml`. | Instal·lació de Docker, proves d'integració, ProofHub i actes. |
| **Sprint 3** | Proves de resiliència, esquema de xarxa i tancament | Proves operatives i simulació de caiguda de nodes redundants (S2/S3) revisant logs de S1. | Disseny de l'esquema de xarxa (Packet Tracer) i revisió de l'arbre de documentació Markdown. | Repàs conjunt per a la defensa oral, Sprint Review final i actes. |
