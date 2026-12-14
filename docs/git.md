Per permetre que el servidor desplegat a IsardVDI es connecti de forma segura a GitHub sense introduir usuari i contrasenya a cada operació, s'ha configurat un parell de claus pública/privada (Ed25519):

1. Generació de la clau al servidor:
   `ssh-keygen -t ed25519 -C "jordi.bravosalas.7e8@itb.cat"`
2. Visualització de la clau pública (`~/.ssh/id_ed25519.pub`) i registre a l'apartat *Deploy keys* (amb permisos de lectura i escriptura) del repositori a GitHub.
3. Clonació del repositori utilitzant l'adreça SSH (`git@github.com:12jordi/P0.1-extagram.git`).
## 2. Comandes bàsiques utilitzades en el projecte

* **`git clone <url_ssh>`**: Descarrega una còpia completa del repositori remot al servidor local per primera vegada.
* **`git pull`**: Descarrega i fusiona al servidor local els últims canvis que un altre membre de l'equip hagi pujat al repositori remot.
* **`git add <fitxers>`**: Afegeix els fitxers nous o modificats a l'àrea de preparació (*staging area*) abans de confirmar-los.
* **`git commit -m "<missatge>"`**: Desa una instantània dels canvis preparats al historial local de Git amb un missatge descriptiu.
* **`git push`**: Puja els *commits* confirmats localment cap al repositori remot de GitHub.
