create table advertisement
(
    id          integer not null
        constraint advertisement_pk
            primary key autoincrement,
    title       text not null,
    description text not null,
    url         text,
    image_url   text,
    active      integer default 1
);

INSERT INTO advertisement (title, description, url, image_url, active) VALUES
('Super Laptop 2025', 'Najnowszy model laptopa z procesorem najnowszej generacji. Idealne rozwiązanie dla profesjonalistów i graczy. Wysoka wydajność w przystępnej cenie!', 'https://example.com/laptop', 'https://via.placeholder.com/300x200/007bff/ffffff?text=Laptop+2025', 1),

('Kursy Programowania Online', 'Naucz się programować od podstaw! Kompleksowe kursy online z języków Python, JavaScript, PHP. Certyfikat po ukończeniu kursu. Zapisz się już dziś!', 'https://example.com/kursy', 'https://via.placeholder.com/300x200/28a745/ffffff?text=Kursy+Online', 1),

('Smartwatch Premium', 'Elegancki smartwatch z funkcjami monitorowania zdrowia, GPS i długim czasem pracy na baterii. Dostępny w różnych kolorach.', 'https://example.com/smartwatch', 'https://via.placeholder.com/300x200/dc3545/ffffff?text=Smartwatch', 1),

('Hosting WWW', 'Profesjonalny hosting dla Twojej strony internetowej. 99.9% uptime, szybkie serwery SSD, darmowy certyfikat SSL. Pierwsze 3 miesiące za pół ceny!', 'https://example.com/hosting', 'https://via.placeholder.com/300x200/ffc107/333333?text=Hosting+WWW', 0),

('E-book: Programowanie w PHP', 'Kompleksowy przewodnik po programowaniu w PHP. Od podstaw do zaawansowanych technik. Ponad 500 stron praktycznej wiedzy z przykładami kodu.', 'https://example.com/ebook-php', NULL, 1);

