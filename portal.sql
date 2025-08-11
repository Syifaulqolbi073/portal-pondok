CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','guru','santri') NOT NULL
);

INSERT INTO users (username, password, role) VALUES
('admin',  '$2y$10$N9qo8uLOickgx2ZMRZo5ePOyWu6z8vYtD1nD1G5.2V7e5G6mS7Qz.', 'admin'),
('guru',   '$2y$10$N9qo8uLOickgx2ZMRZo5ePOyWu6z8vYtD1nD1G5.2V7e5G6mS7Qz.', 'guru'),
('santri', '$2y$10$N9qo8uLOickgx2ZMRZo5ePOyWu6z8vYtD1nD1G5.2V7e5G6mS7Qz.', 'santri');

CREATE TABLE santri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    tempat_lahir VARCHAR(50),
    tgl_lahir DATE,
    alamat TEXT,
    nama_wali VARCHAR(100)
);
