-- Удаляем таблицы в обратном порядке зависимостей, чтобы скрипт можно было запускать повторно
DROP TABLE IF EXISTS likes CASCADE;
DROP TABLE IF EXISTS messages CASCADE;
DROP TABLE IF EXISTS friendships CASCADE;
DROP TABLE IF EXISTS posts CASCADE;
DROP TABLE IF EXISTS users CASCADE;

-- 1. Пользователи
CREATE TABLE users (
                       id SERIAL PRIMARY KEY,
                       username VARCHAR(50) NOT NULL UNIQUE,
                       email VARCHAR(100) NOT NULL UNIQUE,
                       password_hash VARCHAR(255) NOT NULL,
                       full_name VARCHAR(150),
                       avatar VARCHAR(255) DEFAULT 'default.png',
                       bio TEXT,
                       theme VARCHAR(10) DEFAULT 'light', -- Поле для тёмной/светлой темы
                       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Посты
CREATE TABLE posts (
                       id SERIAL PRIMARY KEY,
                       user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                       content TEXT,
                       image VARCHAR(255), -- Путь к загруженному файлу
                       media_type VARCHAR(20), -- 'image' или 'video'
                       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Дружба
CREATE TABLE friendships (
                             id SERIAL PRIMARY KEY,
                             user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                             friend_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                             status VARCHAR(10) DEFAULT 'pending' CHECK (status IN ('pending','accepted')),
                             created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                             UNIQUE (user_id, friend_id)
);

-- 4. Сообщения
CREATE TABLE messages (
                          id SERIAL PRIMARY KEY,
                          sender_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                          receiver_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                          content TEXT NOT NULL,
                          is_read BOOLEAN DEFAULT FALSE,
                          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Лайки
CREATE TABLE likes (
                       id SERIAL PRIMARY KEY,
                       user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                       post_id INT NOT NULL REFERENCES posts(id) ON DELETE CASCADE,
                       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                       UNIQUE (user_id, post_id)
);

-- Создаём индексы для ускорения поиска (хорошая практика для курсовой)
CREATE INDEX idx_posts_user_id ON posts(user_id);
CREATE INDEX idx_messages_sender ON messages(sender_id);
CREATE INDEX idx_messages_receiver ON messages(receiver_id);
CREATE INDEX idx_friendships_user ON friendships(user_id);