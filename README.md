# Rentri

**Client API RENTRI per l'ecosistema Laraxot.**

Il modulo Rentri parla con RENTRI, il registro elettronico nazionale per la
tracciabilità dei rifiuti: FIR digitale (xFIR), firma, accettazione, dati
dei rifiuti pericolosi e trasmissione del registro di carico e scarico,
con autenticazione AgID ModI.

Le applicazioni ospiti (per esempio Roosko) usano questo modulo come unico
punto di integrazione verso RENTRI, senza conoscere il protocollo.

## Struttura

Modulo nwidart/laravel-modules standard: `app/`, `config/`, `database/`,
`lang/`, `resources/`, `routes/`, `tests/`. Dipendenze dichiarate in
`composer.json`: `ext-openssl` e `firebase/php-jwt` per la firma e
l'autenticazione.

## Documentazione

- [Indice della documentazione](docs/README.md)

## Sviluppo

- Branch di lavoro: `dev`
- Stack: Laravel 13, Filament 5, PHP
- Le credenziali e i certificati RENTRI sono configurazione
  dell'applicazione ospite e non vanno mai committati.

## Contribuire

Apri una issue su [GitHub](https://github.com/laraxot/module_rentri_fila5/issues)
per proporre modifiche.

## Licenza

MIT, come dichiarato in `composer.json`.

## Confini
Solo client/adempimento RENTRI (FIR digitale, firma, trasmissione): il dominio rifiuti vive in Waste/Roosko, documenti e firme in Media.

## Documentazione
Manuali per tipo di utente in [`docs/manuals/`](docs/manuals/).
