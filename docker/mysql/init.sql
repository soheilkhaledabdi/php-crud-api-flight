CREATE DATABASE IF NOT EXISTS flight_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS flight_api_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

GRANT ALL PRIVILEGES ON flight_api.* TO 'flight'@'%';
GRANT ALL PRIVILEGES ON flight_api_test.* TO 'flight'@'%';
FLUSH PRIVILEGES;
