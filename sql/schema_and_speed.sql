

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','staff','customer') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE vehicles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  plate_no VARCHAR(20) NOT NULL UNIQUE,
  make VARCHAR(60) NOT NULL,
  model VARCHAR(60) NOT NULL,
  year SMALLINT NOT NULL,
  daily_rate DECIMAL(10,2) NOT NULL,
  status ENUM('available','rented','maintenance') NOT NULL DEFAULT 'available',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_make_model (make, model),
  INDEX idx_status (status)
) ENGINE=InnoDB;

CREATE TABLE rentals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT NOT NULL,
  customer_name VARCHAR(120) NOT NULL,
  customer_phone VARCHAR(30) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  returned_at DATETIME NULL,
  total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_rentals_vehicle
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_vehicle_dates (vehicle_id, start_date, end_date)
) ENGINE=InnoDB;

-- Seed user (username: admin, password: Admin@123)
-- If login fails with "Invalid credentials", open reset_admin_password.php once in browser, then delete that file.
INSERT INTO users (username, password_hash, role)
VALUES ('admin', '$2y$10$QJmVj7N6oEJ9p9G6dMZpD.5dV3ZQq7Q5v3H4yPZbS4mB.4y7K9p3i', 'admin');

-- Seed vehicles
INSERT INTO vehicles (plate_no, make, model, year, daily_rate, status) VALUES
('BA-12-3456','Toyota','Corolla',2020,45.00,'available'),
('BA-22-1111','Honda','Civic',2019,48.00,'available'),
('BA-77-2222','Nissan','X-Trail',2021,70.00,'maintenance');
