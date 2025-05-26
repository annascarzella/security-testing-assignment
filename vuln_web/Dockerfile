FROM php:8.2-cli

# Install SQLite
RUN apt-get update && apt-get install -y sqlite3

# Create database with users and notes tables
RUN sqlite3 /tmp/users.db "\
CREATE TABLE users (name TEXT, password TEXT); \
INSERT INTO users VALUES ('admin', 'admin'); \
INSERT INTO users VALUES ('guest', 'guest'); \
INSERT INTO users VALUES ('alice', 'wonderland'); \
INSERT INTO users VALUES ('bob', 'builder'); \
CREATE TABLE notes (id INTEGER PRIMARY KEY AUTOINCREMENT, owner TEXT, filename TEXT); \
CREATE TABLE bug_reports (id INTEGER PRIMARY KEY AUTOINCREMENT, reporter TEXT, content TEXT); \
CREATE TABLE sessions (token TEXT PRIMARY KEY, username TEXT);"


# Start PHP built-in web server
CMD ["php", "-S", "0.0.0.0:80", "-t", "/var/www/html"]
