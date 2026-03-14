CREATE TABLE polls (id SERIAL PRIMARY KEY, title TEXT);
CREATE TABLE questions (id SERIAL PRIMARY KEY, poll_id INT REFERENCES polls(id), question_text TEXT);
CREATE TABLE options (id SERIAL PRIMARY KEY, question_id INT REFERENCES questions(id), option_text TEXT, votes INT DEFAULT 0);
