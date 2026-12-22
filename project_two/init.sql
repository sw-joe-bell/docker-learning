CREATE TABLE books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL
);

INSERT INTO books (title, author) VALUES
    ('The Hobbit', 'J. R. R. Tolkien'),
    ('Dune', 'Frank Herbert');
