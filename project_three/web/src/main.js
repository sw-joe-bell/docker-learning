import './style.css';

const list = document.querySelector('#books');
const error = document.querySelector('#error');
const form = document.querySelector('#add-book');

async function request(options = {}) {
  const response = await fetch('/api/books', {
    ...options,
    headers: { Accept: 'application/json' },
  });

  if (!response.ok) {
    throw new Error(`The API returned status ${response.status}`);
  }

  return response;
}

async function showBooks() {
  const books = await (await request()).json();

  list.replaceChildren(
    ...books.map((book) => {
      const item = document.createElement('li');
      item.textContent = `${book.title} by ${book.author}`;
      return item;
    }),
  );
}

async function run(action) {
  error.textContent = '';

  try {
    await action();
  } catch (e) {
    error.textContent = e.message;
  }
}

form.addEventListener('submit', (event) => {
  event.preventDefault();

  run(async () => {
    await request({ method: 'POST', body: new FormData(form) });
    form.reset();
    await showBooks();
  });
});

run(showBooks);
