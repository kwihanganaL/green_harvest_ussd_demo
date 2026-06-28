CREATE TABLE IF NOT EXISTS workshops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    venue VARCHAR(255),
    date_time DATETIME,
    seats_booked INT DEFAULT 0
);

INSERT INTO workshops (title, venue, date_time) VALUES
('Irrigation techniques', 'Green Center A', '2025-06-01 10:00:00'),
('Pest management', 'Green Center B', '2025-06-02 11:00:00'),
('Post-harvest handling', 'Green Center C', '2025-06-03 12:00:00');
