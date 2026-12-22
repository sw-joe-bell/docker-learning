<!doctype html>
<html lang="en-GB">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width" />
    <title>Books</title>
  </head>
  <body>
    <h1>Books</h1>
    <ul>
      @foreach ($books as $book)
        <li>{{ $book->title }} by {{ $book->author }}</li>
      @endforeach
    </ul>

    <h2>Add a book</h2>
    <form method="POST" action="/books">
      @csrf
      <label>Title <input name="title" maxlength="255" required /></label>
      <label>Author <input name="author" maxlength="255" required /></label>
      <button type="submit">Add</button>
    </form>
  </body>
</html>
