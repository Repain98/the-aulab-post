# The Aulab Post

Piattaforma di news/blog sviluppata con Laravel 13 e Bootstrap 5.

## Funzionalità Implementate

### User Story 1 — Authentication e Creazione Articolo

- Utente deve potersi registrare/loggare in piattaforma
- Bottone “inserisci articolo” in home solo a utenti loggati
- Articolo composto da:
    - Titolo
    - Sottotitolo
    - Corpo del Testo
    - Immagine di copertina
- Categorie dell'annuncio pre-compilate
- La relazione tra Categoria e Annuncio è 1-a-N
- La relazione tra Utente e Annuncio è 1-a-N
- Ad annuncio inserito visualizzare un messaggio di conferma

### User Story 2 — Visualizzazione Degli Articoli

- Nella home, solo gli articoli più recenti
- In home e index, ordine dal più recente al più vecchio
- Pagina dettaglio per ogni articolo
- Click per ricerca per categoria
- Click per ricerca per scrittore

## Prossime Funzionalità

### User Story 3 — Admin, Revisor e Writer

- Tre nuovi ruoli: Admin, Revisor, Writer `in sviluppo`
- Un utente registrato richiede di entrare a far parte del team tramite un form di "lavora con noi" `in sviluppo`
- Creazione di una dashboard per il proprietario della piattaforma per poter gestire le richieste `in sviluppo`
- Gli utenti revisori avranno una sezione a loro dedicata con tutti gli articoli da revisionare `in sviluppo`
- Bottone accetta articolo `in sviluppo`
- Bottone rifiuta articolo `in sviluppo`

### User Story 4 — Ricerca Full-Text

- Implementazione della ricerca full-text
    - Ricerca per titolo
    - Ricerca per sottotitolo
    - Ricerca per categoria

### User Story 5 — Tags e Categorie Dinamiche

- Creazione dei Tags
- La relazione tra Tags e Articoli è N-a-N
- Permettere solo all'admin modifica e cancellazione dei tags
- Permettere solo all'admin la modifica e cancellazione delle categorie
  <br><br>
  EXTRA:
- Richiamare i tags nei metadati della pagina di dettaglio

### User Story 6 — Writer Dashboard

- Creazione di una dashboard dedicata ai writer
- Permettere solo al writer specifico la modifica di un articolo
- Permettere solo al writer specifico la cancellazione di un articolo
  <br><br>
  EXTRA:
- Se l'articolo viene modificato, deve ritornare alla revisione
- Se l’immagine di un articolo viene modificata, cancellare la vecchia immagine dallo Storage
- Quando l’articolo viene cancellato, cancellare anche l’immagine dallo Storage

### EXTRA - User Story 7 — Slug e Tempo di Lettura

- Slug del titolo nell’uri della pagina di dettaglio
- Calcolo dei minuti di lettura dell’articolo

## Stack Tecnologico

- **Frontend:** Bootstrap 5, Bootstrap Icons, Vite
- **Backend:** PHP 8.3+, Laravel 13, Laravel Fortify
- **Database:** MySQL

## Installazione

```bash
git clone <repository>
cd The-Aulab-Post
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

In un secondo terminale:

```bash
npm run dev
```

Oppure, per avviare server, queue e Vite simultaneamente:

```bash
composer run dev
```
