# Gestor de tasques MVC

Aplicació PHP nativa per gestionar tasques amb el patró Model-Vista-Controlador, PDO i MySQL.

## Preparació de la base de dades

1. Inicia MySQL a XAMPP o al teu entorn local.
2. Executa `database.sql` des de phpMyAdmin o des del client MySQL. Crea `mini_mvc`, la taula `tasques` i cinc registres d'exemple.
3. La connexió predeterminada és `127.0.0.1`, base de dades `mini_mvc`, usuari `root` i contrasenya buida. Si el teu entorn és diferent, configura `DB_HOST`, `DB_NAME`, `DB_USER` i `DB_PASSWORD` abans d'iniciar PHP.
4. Comprova que les extensions `pdo_mysql` i `mbstring` estiguin activades. L'script SQL conserva les tasques existents i no duplica les dades d'exemple quan es torna a executar.

## Iniciar l'aplicació

Des de la carpeta `B2/T3`, executa:

```text
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t . index.php
```

Obre `http://127.0.0.1:8000`. El servidor integrat fa servir `index.php` com a router. A Apache, activa `mod_rewrite` i permet l'ús de `.htaccess`.

## Rutes

- `GET /`: inici.
- `GET /tasques`: llistat i total.
- `GET /tasques/create` i `POST /tasques`: formulari i creació.
- `GET /tasques/{id}/edit` i `POST /tasques/{id}`: formulari i actualització.
- `POST /tasques/{id}/delete`: eliminació amb confirmació del navegador.

Els errors de base de dades es desen al registre de PHP; a la pàgina es mostra un missatge sense exposar-ne els detalls.

La confirmació d'eliminació es mostra en un diàleg de Bootstrap abans d'enviar el formulari. Les pàgines 404 indiquen la ruta que s'ha provat, i el footer es manté visible al peu de la finestra també quan el llistat és més llarg que la pantalla.

## Vídeo demostratiu

El vídeo mostra les operacions CRUD, un error de validació i les pàgines 404.

[Veure la demostració a YouTube](https://youtu.be/GpqtzIOWySU)
