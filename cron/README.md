# Automatyczne Usuwanie Niezweryfikowanych Sklepów

Ten folder zawiera skrypty CRON do automatycznego zarządzania sklepami.

## Skrypt: cleanup-unverified-shops.php

**Cel:** Automatyczne usuwanie niezweryfikowanych sklepów starszych niż 30 minut.

**Funkcjonalność:**
- Wyszukuje sklepy z `is_verified = 0` utworzone ponad 30 minut temu
- Przed usunięciem archiwizuje dane kontaktowe (email, telefon) do tabeli `deleted_users_archive`
- Usuwa sklep i wszystkie powiązane dane (produkty są usuwane automatycznie przez CASCADE)
- Loguje wszystkie operacje z timestampem

## Konfiguracja CRON

### Dla Local by Flywheel (macOS)

1. **Otwórz terminal i edytuj crontab:**
```bash
crontab -e
```

2. **Dodaj następującą linię** (uruchamia skrypt co 5 minut):
```bash
*/5 * * * * /usr/bin/php /Users/slawomirgoleniak/Local\ Sites/qrcode-cms/app/public/newref/cron/cleanup-unverified-shops.php >> /Users/slawomirgoleniak/Local\ Sites/qrcode-cms/app/public/newref/cron/cleanup.log 2>&1
```

3. **Zapisz i wyjdź** (w vi/vim: naciśnij `ESC`, wpisz `:wq`, naciśnij `ENTER`)

### Dla standardowego serwera Linux

```bash
*/5 * * * * /usr/bin/php /path/to/your/newref/cron/cleanup-unverified-shops.php >> /path/to/logs/cleanup.log 2>&1
```

### Wyjaśnienie konfiguracji CRON

- `*/5 * * * *` - uruchamia co 5 minut
- `/usr/bin/php` - ścieżka do PHP (sprawdź: `which php`)
- `>> cleanup.log` - przekierowuje output do pliku log
- `2>&1` - przekierowuje błędy także do log file

## Testowanie Manualne

Możesz uruchomić skrypt ręcznie z terminala:

```bash
cd /Users/slawomirgoleniak/Local\ Sites/qrcode-cms/app/public/newref
php cron/cleanup-unverified-shops.php
```

## Monitorowanie

Sprawdź logi w pliku `cleanup.log`:
```bash
tail -f /Users/slawomirgoleniak/Local\ Sites/qrcode-cms/app/public/newref/cron/cleanup.log
```

## Wyłączanie CRON

Aby wyłączyć automatyczne usuwanie:
```bash
crontab -e
```
Usuń lub zakomentuj linię ze skryptem (dodaj `#` na początku linii).

## Uwagi

- Skrypt jest bezpieczny - archiwizuje dane przed usunięciem
- Można zmienić limit czasu modyfikując parametr w `getUnverifiedShops(30)` - liczba w minutach
- Logi zawierają timestamp każdej operacji dla łatwego debugowania
