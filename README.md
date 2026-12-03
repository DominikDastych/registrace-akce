# Akce a registrace účastníků

Katalog akcí s registracemi návštěvníků (Laravel 13, SQLite, Blade).

## Funkce

- **Správa akcí (CRUD)** – `/events` (seznam, vytvoření, detail s registracemi, úprava, smazání).
- **Veřejný katalog** – `/` zobrazuje pouze **publikované budoucí** akce, s filtrem podle **měsíce** a **místa**.
- **Detail akce a registrace** – `/akce/{id}`: formulář registrace, zobrazení zbývající kapacity;
  po naplnění kapacity se registrace uzavře. Neveřejné a proběhlé akce vrací 404.
- **Responzivní Blade komponenta** karty akce – `<x-event-card :event="$event" />`
  (`resources/views/components/event-card.blade.php`).

## Datový model

| Event | Registration |
|---|---|
| title, location, starts_at, capacity, published | event_id, name, email, registered_at |

## Validace

- Název a místo jsou povinné, kapacita je alespoň 1 (`app/Http/Requests/EventRequest.php`).
- E-mail registrace musí být platný a na jednu akci se nesmí registrovat dvakrát
  (`app/Http/Requests/RegistrationRequest.php` + unikátní index `event_id, email` v DB).
- Kapacita se kontroluje v transakci se zámkem řádku akce (`RegistrationController`).

## Spuštění

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

## Testy

```bash
php artisan test
```

Testy pokrývají mj. neveřejnou akci, duplicitní e-mail, plnou kapacitu, filtr a CRUD.
Automaticky se spouští přes GitHub Actions (`.github/workflows/tests.yml`).
