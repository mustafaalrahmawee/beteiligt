-- Eigene Datenbank für die Tests, damit sie die Daten in "beteiligt" nie anfassen.
-- MySQL führt diese Datei nur aus, wenn das Volume neu ist.
CREATE DATABASE IF NOT EXISTS beteiligt_test;
GRANT ALL PRIVILEGES ON beteiligt_test.* TO 'beteiligt'@'%';
