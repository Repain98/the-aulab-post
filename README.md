# The Aulab Post

**The Aulab Post** è una piattaforma editoriale e portale di news full-stack sviluppato con **Laravel 13** e **Bootstrap 5**. L'applicazione gestisce l'intero ciclo di vita di un articolo, dalla stesura da parte degli autori fino alla revisione editoriale e alla pubblicazione.

---

## Funzionalità Principali

* **Autenticazione e Gestione Ruoli:** Sistema di registrazione e login tramite **Laravel Fortify** con tre livelli di accesso dedicati (**Admin**, **Revisor**, **Writer**). Gli utenti registrati possono candidarsi per entrare nel team tramite un form *"Lavora con noi"*.
* **Flusso di Revisione Editoriale:** Dashboard dedicata ai revisori per approvare o rifiutare gli articoli prima della pubblicazione. Se un autore modifica un articolo già approvato, il sistema lo rimette automaticamente in stato di revisione.
* **Dashboard Autori e Gestione Media:** Area riservata ai *Writer* per creare, modificare ed eliminare i propri articoli. Il sistema gestisce l'upload delle immagini di copertina e rimuove automaticamente i file obsoleti dallo Storage in caso di aggiornamento o eliminazione.
* **Ricerca Full-Text e Filtri:** Ricerca istantanea su titolo, sottotitolo e categorie implementata con **Laravel Scout** e driver **TNTSearch**, affiancata da filtri per autore, categoria e tag.
* **Tassonomia Dinamica e SEO:** Gestione completa di categorie (relazione `1:N`) e tag (relazione `N:N`) lato Admin. Generazione automatica di **slug** parlanti negli URL, metadati per i tag e calcolo dinamico del tempo di lettura stimato.

---

## Stack Tecnologico

* **Backend:** PHP 8.3+, Laravel 13, Laravel Fortify, Laravel Scout (TNTSearch)
* **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Vite
* **Database:** MySQL

---

## Installazione Locale

Per eseguire il progetto in locale, segui questi passaggi:

1. **Clona il repository:**
   ```bash
   git clone https://github.com/Repain98/the-aulab-post
   cd the-aulab-post
   ```

2. **Installa le dipendenze PHP e Node:**
   ```bash
   composer install
   npm install
   ```

3. **Configura l'ambiente:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Apri il file `.env` e inserisci i dati di connessione al tuo database MySQL.*

4. **Esegui le migrazioni e collega lo storage:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Avvia il server di sviluppo:**
   ```bash
   npm run dev
   php artisan serve
   ```
