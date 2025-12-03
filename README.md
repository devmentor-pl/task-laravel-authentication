> ⭐ ***README** to coś więcej niż opis. Poprzez nie **pokazujesz swoje mocne strony** – swoją dokładność, sposób myślenia i podejście do rozwiązywania problemów. Niech Twoje README pokaże, że masz **świetne predyspozycje do rozwoju!***
> 
> 🎁 *Zacznij od razu. Skorzystaj z **[szablonu README i wskazówek](https://github.com/devmentor-pl/readme-template)**.* 

&nbsp;

# Laravel: Authentication (20-23)

Wykorzystaj system generowania faktur z [poprzedniego projektu](https://github.com/devmentor-pl/task-laravel-forms).

Dodaj do niego obsługę użytkoników i ogranicz dostęp do danych jedynie ich właścicielom.

Ponieważ generowanie faktur i zmiany w nich są bardzo newralgiczne to zastosuj "wersjonowanie" ich zmian. Każda zmiana w bazie to tak na prawdę nowy rekord z aktualnymi danymi, który jest oznaczony jak "aktywny".

Zaprojektj mechanizm, który pozwoli wrócić do dowolnej wersji faktury.

## Podpowiedź:

> Aby to obsłużyć, potrzebujemy w tabeli kilku dodatkowych kolumn:
> - `invoice_uuid` – stały identyfikator faktury, który łączy wszystkie jego wersje np. `MD5()`.
> - `version` – numer kolejny wersji, kolejna to `MAX() + 1`.
> - `is_active` – flaga, która mówi nam szybko, który wiersz jest tym "najnowszym".


&nbsp;

> ⭐ ***README** to coś więcej niż opis. Poprzez nie **pokazujesz swoje mocne strony** – swoją dokładność, sposób myślenia i podejście do rozwiązywania problemów. Niech Twoje README pokaże, że masz **świetne predyspozycje do rozwoju!***
> 
> 🎁 *Zacznij od razu. Skorzystaj z **[szablonu README i wskazówek](https://github.com/devmentor-pl/readme-template)**.* 