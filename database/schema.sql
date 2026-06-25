CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_email (email)
);

CREATE TABLE events (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  start_date DATETIME NOT NULL,
  end_date DATETIME NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE artists (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  bio TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE venues (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  address VARCHAR(255) NOT NULL,
  capacity INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE tickets (
  id INT AUTO_INCREMENT,
  event_id INT NOT NULL,
  user_id INT NOT NULL,
  ticket_number VARCHAR(255) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (event_id) REFERENCES events(id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  INDEX idx_event_id (event_id),
  INDEX idx_user_id (user_id)
);

CREATE TABLE event_artists (
  event_id INT NOT NULL,
  artist_id INT NOT NULL,
  PRIMARY KEY (event_id, artist_id),
  FOREIGN KEY (event_id) REFERENCES events(id),
  FOREIGN KEY (artist_id) REFERENCES artists(id),
  INDEX idx_event_id (event_id),
  INDEX idx_artist_id (artist_id)
);

CREATE TABLE event_venues (
  event_id INT NOT NULL,
  venue_id INT NOT NULL,
  PRIMARY KEY (event_id, venue_id),
  FOREIGN KEY (event_id) REFERENCES events(id),
  FOREIGN KEY (venue_id) REFERENCES venues(id),
  INDEX idx_event_id (event_id),
  INDEX idx_venue_id (venue_id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin'),
('user1', 'user1@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'user'),
('guest1', 'guest1@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'guest');

INSERT INTO events (title, description, start_date, end_date) VALUES
('Event 1', 'This is event 1', '2024-01-01 10:00:00', '2024-01-01 12:00:00'),
('Event 2', 'This is event 2', '2024-01-02 10:00:00', '2024-01-02 12:00:00'),
('Event 3', 'This is event 3', '2024-01-03 10:00:00', '2024-01-03 12:00:00');

INSERT INTO artists (name, bio) VALUES
('Artist 1', 'This is artist 1'),
('Artist 2', 'This is artist 2'),
('Artist 3', 'This is artist 3');

INSERT INTO venues (name, address, capacity) VALUES
('Venue 1', 'Address 1', 1000),
('Venue 2', 'Address 2', 2000),
('Venue 3', 'Address 3', 3000);

INSERT INTO tickets (event_id, user_id, ticket_number, price) VALUES
(1, 1, 'T001', 10.00),
(1, 2, 'T002', 10.00),
(2, 1, 'T003', 20.00);

INSERT INTO event_artists (event_id, artist_id) VALUES
(1, 1),
(1, 2),
(2, 2),
(2, 3);

INSERT INTO event_venues (event_id, venue_id) VALUES
(1, 1),
(2, 2),
(3, 3);