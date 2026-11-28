CREATE DATABASE IF NOT EXISTS cineverse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE cineverse;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(70) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(10) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    active TINYINT NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movies (
    id BIGINT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    data LONGTEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cinemas (
    id INT PRIMARY KEY,
    name VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS combos (
    id INT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    description VARCHAR(150) NOT NULL,
    price INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS schedules (
    slot_key VARCHAR(80) PRIMARY KEY,
    movie_id BIGINT NOT NULL,
    cinema_id INT NOT NULL,
    show_date DATE NOT NULL,
    times LONGTEXT NOT NULL,
    FOREIGN KEY(movie_id) REFERENCES movies(id),
    FOREIGN KEY(cinema_id) REFERENCES cinemas(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
    id VARCHAR(40) PRIMARY KEY,
    user_id BIGINT NOT NULL,
    movie_id BIGINT NOT NULL,
    slot_key VARCHAR(100) NOT NULL,
    status VARCHAR(30) NOT NULL,
    total INT NOT NULL,
    data LONGTEXT NOT NULL,
    created_at DATETIME NOT NULL,
    FOREIGN KEY(user_id) REFERENCES users(id),
    FOREIGN KEY(movie_id) REFERENCES movies(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS booked_seats (
    slot_key VARCHAR(100) NOT NULL,
    seat VARCHAR(3) NOT NULL,
    booking_id VARCHAR(40) NOT NULL,
    PRIMARY KEY(slot_key,seat),
    FOREIGN KEY(booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS favorites (
    user_id BIGINT NOT NULL,
    movie_id BIGINT NOT NULL,
    PRIMARY KEY(user_id,movie_id),
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY(movie_id) REFERENCES movies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reset_tokens (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    token_hash VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS auth_attempts (
    attempt_key VARCHAR(64) PRIMARY KEY,
    attempts INT NOT NULL,
    expires_at DATETIME NOT NULL
) ENGINE=InnoDB;

START TRANSACTION;
INSERT INTO users(id,name,email,phone,password,role,active) VALUES ('1','Quản trị viên','admin@cineverse.vn','0900000000','$2y$12$H42xdfaRq3bgQg2NU3bRX.YqkwgQqyBAnM4ofvsRmHz9Qez7Y/npO','admin','1');
INSERT INTO users(id,name,email,phone,password,role,active) VALUES ('2','Nguyễn Hoàng Vũ','khach@cineverse.vn','0328851734','$2y$12$RE/u4OEMOjDLst924fLZB.78sDZFG.oEVJLYUpCf/WDZqIuXKfjIG','customer','1');
INSERT INTO movies VALUES ('1','Hành tinh cát','{"id": 1, "title": "Hành tinh cát", "genre": "Khoa học viễn tưởng", "duration": 166, "age": "T13", "director": "Denis Aurora", "description": "Một thông điệp từ hành tinh xa xôi đưa nhà thám hiểm trẻ vào hành trình băng qua những sa mạc bất tận. Giữa quyền lực và định mệnh, cậu phải lựa chọn tương lai của chính mình.", "rating": 8.8, "poster": 0, "status": "now", "cinemas": [0, 1, 2], "trailer": "https://www.youtube.com/results?search_query=official%20movie%20trailer%20H%C3%A0nh%20tinh%20c%C3%A1t"}');
INSERT INTO movies VALUES ('2','Dưới đáy đại dương','{"id": 2, "title": "Dưới đáy đại dương", "genre": "Phiêu lưu", "duration": 124, "age": "P", "director": "Linh Ocean", "description": "Theo chân đoàn thám hiểm khám phá thành phố bị lãng quên dưới đại dương, nơi mỗi bí mật đều có một cái giá.", "rating": 8.4, "poster": 1, "status": "now", "cinemas": [0, 1, 2], "trailer": "https://www.youtube.com/results?search_query=official%20movie%20trailer%20D%C6%B0%E1%BB%9Bi%20%C4%91%C3%A1y%20%C4%91%E1%BA%A1i%20d%C6%B0%C6%A1ng"}');
INSERT INTO movies VALUES ('3','Chuyến tàu đêm','{"id": 3, "title": "Chuyến tàu đêm", "genre": "Giật gân", "duration": 118, "age": "T18", "director": "Trần Minh", "description": "Một hành khách biến mất trên chuyến tàu cuối cùng. Khi đêm buông xuống, không ai còn có thể tin tưởng người bên cạnh.", "rating": 8.1, "poster": 2, "status": "now", "cinemas": [0, 1, 2], "trailer": "https://www.youtube.com/results?search_query=official%20movie%20trailer%20Chuy%E1%BA%BFn%20t%C3%A0u%20%C4%91%C3%AAm"}');
INSERT INTO movies VALUES ('4','Mùa hè rực rỡ','{"id": 4, "title": "Mùa hè rực rỡ", "genre": "Tình cảm", "duration": 112, "age": "T13", "director": "An Nhiên", "description": "Những người bạn gặp lại nhau trong mùa hè cuối cùng trước khi trưởng thành. Một câu chuyện ấm áp về tình bạn, ước mơ và những điều chưa kịp nói.", "rating": 8.6, "poster": 3, "status": "now", "cinemas": [0, 1, 2], "trailer": "https://www.youtube.com/results?search_query=official%20movie%20trailer%20M%C3%B9a%20h%C3%A8%20r%E1%BB%B1c%20r%E1%BB%A1"}');
INSERT INTO movies VALUES ('5','Thành phố ánh sáng','{"id": 5, "title": "Thành phố ánh sáng", "genre": "Khoa học viễn tưởng", "duration": 135, "age": "T16", "director": "Alex Nova", "description": "Trong thành phố không bao giờ tắt đèn, một kỹ sư trẻ tìm thấy tín hiệu có thể thay đổi cuộc sống của hàng triệu người.", "rating": 8.3, "poster": 4, "status": "now", "cinemas": [0, 1, 2], "trailer": "https://www.youtube.com/results?search_query=official%20movie%20trailer%20Th%C3%A0nh%20ph%E1%BB%91%20%C3%A1nh%20s%C3%A1ng"}');
INSERT INTO movies VALUES ('6','Khu rừng bí ẩn','{"id": 6, "title": "Khu rừng bí ẩn", "genre": "Hoạt hình", "duration": 98, "age": "P", "director": "Mia Woods", "description": "Cô bé và người bạn nhỏ lên đường giải cứu khu rừng kỳ diệu. Chuyến phiêu lưu đầy sắc màu dành cho cả gia đình.", "rating": 8.7, "poster": 5, "status": "now", "cinemas": [0, 1, 2], "trailer": "https://www.youtube.com/results?search_query=official%20movie%20trailer%20Khu%20r%E1%BB%ABng%20b%C3%AD%20%E1%BA%A9n"}');
INSERT INTO movies VALUES ('7','Vượt giới hạn','{"id": 7, "title": "Vượt giới hạn", "genre": "Hành động", "duration": 130, "age": "T16", "director": "David Lane", "description": "Một tay đua trở lại đường đua sau chấn thương, đối mặt thử thách lớn nhất trong sự nghiệp.", "rating": 8, "poster": 6, "status": "soon", "cinemas": [0, 1, 2], "trailer": "https://www.youtube.com/results?search_query=official%20movie%20trailer%20V%C6%B0%E1%BB%A3t%20gi%E1%BB%9Bi%20h%E1%BA%A1n"}');
INSERT INTO movies VALUES ('8','Gửi thời thanh xuân','{"id": 8, "title": "Gửi thời thanh xuân", "genre": "Tình cảm", "duration": 108, "age": "T13", "director": "Nguyễn An", "description": "Một lá thư cũ nối lại những ký ức đã ngủ quên, mở ra cuộc gặp gỡ sau mười năm xa cách.", "rating": 8.2, "poster": 7, "status": "soon", "cinemas": [0, 1, 2], "trailer": "https://www.youtube.com/results?search_query=official%20movie%20trailer%20G%E1%BB%ADi%20th%E1%BB%9Di%20thanh%20xu%C3%A2n"}');
INSERT INTO cinemas VALUES (0,'Cineverse Vincom Đồng Khởi');
INSERT INTO cinemas VALUES (1,'Cineverse Landmark 81');
INSERT INTO cinemas VALUES (2,'Cineverse Đà Nẵng');
INSERT INTO combos VALUES (0,'Solo Night','1 bắp lớn + 1 nước ngọt','69000');
INSERT INTO combos VALUES (1,'Sweet Together','1 bắp lớn + 2 nước ngọt','99000');
INSERT INTO combos VALUES (2,'Family Time','2 bắp lớn + 3 nước ngọt','159000');
COMMIT;
