# DECISIONS

Dziennik decyzji projektowych. Jedna decyzja to jeden wpis. Cel: za miesiąc wiedzieć, **dlaczego** zrobiłem to tak, a nie inaczej.

## Jak dodawać wpis

Kopiuj szablon, wypełnij w 3-5 zdaniach i dodaj na końcu pliku. Nie edytuj starych wpisów. Jeśli zmieniasz zdanie, dodaj nowy wpis i w starym zmień status na `Zastąpiona przez #N`.

```
## #N. Krótki tytuł decyzji
- Data: RRRR-MM-DD
- Status: Przyjęta / Zastąpiona przez #M

**Kontekst:** Jaki problem rozwiązuję i co na to wpływa?
**Decyzja:** Co wybrałem.
**Alternatywy:** Co jeszcze rozważałem i dlaczego odrzuciłem.
**Konsekwencje:** Co to ułatwia, co utrudnia, co trzeba pamiętać.
```

---

## #1. Czysty projekt Laravel + Sanctum zamiast starter kitu
- Data: 2026-12-16
- Status: Przyjęta

**Kontekst:** Celem projektu jest nauka pisania API, a w pracy używam Inertii.
**Decyzja:** Projekt bez starter kitu, z `install:api` (Sanctum). Logowanie i rejestrację piszę sam przez API. Bez frontendu na początku, testy przez Pest.
**Alternatywy:** Starter kit Vue (Inertia) dałby gotowe auth, ale ćwiczyłbym to, co już umiem z pracy.
**Konsekwencje:** Więcej pracy na starcie, ale uczę się tokenów, spójnych odpowiedzi JSON i walidacji w API. Frontend (osobne SPA) może dojść później.

## #2. MariaDB jako baza
- Data: 2026-12-16
- Status: Przyjęta

**Kontekst:** Taką bazę mam dostępną lokalnie i używam jej w pracy.
**Decyzja:** MariaDB, osobna baza dla testów, dedykowany użytkownik zamiast roota.
**Alternatywy:** PostgreSQL ma exclusion constraint, który rozwiązuje kolizje rezerwacji na poziomie bazy, ale nie jest to moje środowisko pracy. SQLite odpada, bo nie nadaje się do testów współbieżności.
**Konsekwencje:** Brak exclusion constraintu, więc zabezpieczenie przed podwójną rezerwacją muszę zrobić inaczej (patrz otwarte pytania).

## #3. Seeder ze stałymi danymi, fabryka z dowolną liczbą unikalnych sal
- Data: 2026-12-16
- Status: Przyjęta

**Kontekst:** Seeder ma odwzorować brief (6 sal o różnej pojemności), a testy muszą móc tworzyć dowolną liczbę sal.
**Decyzja:** `RoomSeeder` zapisuje 6 sal jawnie (nazwa i pojemność). `RoomFactory` generuje nazwę z wzorca `Sala ###` przez `unique()->numerify()`.
**Alternatywy:** Losowe pojemności w seederze (odrzucone: dane różne przy każdym seedowaniu). Stała pula nazw w fabryce (odrzucona: po wyczerpaniu rzuca `OverflowException`, a stan `unique()` może się przenosić między testami).
**Konsekwencje:** Dane do ręcznych testów są powtarzalne, a testy nie wysypują się losowo. Pula 1000 nazw to praktycznie brak limitu.

## #4. Klucze obce z `cascadeOnDelete()`
- Data: 2026-12-16
- Status: Przyjęta

**Kontekst:** Trzeba zdecydować, co dzieje się z rezerwacjami po usunięciu sali albo użytkownika.
**Decyzja:** `reservations.room_id` i `reservations.user_id` mają klucz obcy z kaskadowym usuwaniem.
**Alternatywy:** `restrictOnDelete()` (nie da się usunąć sali z historią) lub `nullOnDelete()` (zachowuje rezerwacje bez właściciela).
**Konsekwencje:** Usunięcie sali albo użytkownika kasuje całą historię jego rezerwacji bezpowrotnie. Do przemyślenia, czy to zachowanie jest akceptowalne, gdy pojawią się raporty albo płatności.

## #5. Indeks złożony `(room_id, starts_at, ends_at)`
- Data: 2026-12-16
- Status: Przyjęta

**Kontekst:** Najczęstsze zapytanie to sprawdzenie, czy w danej sali istnieje rezerwacja nakładająca się na przedział czasu.
**Decyzja:** Jeden indeks złożony: najpierw `room_id`, potem `starts_at`, potem `ends_at`.
**Alternatywy:** Osobne indeksy na każdej kolumnie (gorsze dla tego zapytania).
**Konsekwencje:** Wydajność do zweryfikowania przez `EXPLAIN` przy większej liczbie danych. Trzecia kolumna może okazać się mało pomocna. Decyzja może się zmienić po wyborze strategii przeciw podwójnej rezerwacji.

---

## Otwarte pytania (do rozstrzygnięcia)

Gdy je rozstrzygnę, przenoszę każde do osobnego wpisu powyżej.

- Strategia przeciw podwójnej rezerwacji w MariaDB (blokada pesymistyczna, sloty z `UNIQUE`, `WITHOUT OVERLAPS`, blokada aplikacyjna).
- Strefy czasowe: co zapisuję w bazie i co pokazuję użytkownikowi (UTC w `DATETIME` czy `TIMESTAMP`)? Co z przejściem na czas letni?
- Czy rezerwacje mogą przechodzić przez północ? Jak daleko w przyszłość można rezerwować?
- Co dzieje się z istniejącą rezerwacją, gdy admin blokuje salę na serwis?
- Anulowana rezerwacja: usuwam rekord czy zmieniam status i dlaczego?
- Gdzie mieszka logika tworzenia rezerwacji (kontroler, serwis, akcja)?
