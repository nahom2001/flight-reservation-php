USE flight_reservation_db;

INSERT IGNORE INTO locations (country, city, airport_code) VALUES
('Ethiopia', 'Addis Ababa', 'ADD'),
('Ethiopia', 'Dire Dawa', 'DIR'),
('Ethiopia', 'Bahir Dar', 'BJR'),
('Kenya', 'Nairobi', 'NBO'),
('UAE', 'Dubai', 'DXB'),
('Germany', 'Frankfurt', 'FRA'),
('USA', 'Washington D.C.', 'IAD');

INSERT IGNORE INTO airlines (airline_name, iata_code) VALUES
('Ethiopian Airlines', 'ET'),
('Kenya Airways', 'KQ'),
('Emirates', 'EK'),
('Lufthansa', 'LH'),
('Turkish Airlines', 'TK');

INSERT IGNORE INTO fare_classes (fare_name, description) VALUES
('Economy', 'Standard seating and baggage allowance'),
('Business', 'Priority boarding, lounge access, and lie-flat seating'),
('First Class', 'Private suite, premium dining, and maximum flexibility');