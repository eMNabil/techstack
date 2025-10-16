<!DOCTYPE html>
<html>

<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="container">
        <h1>Edit Book</h1>
        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Title:</label>
                <input type="text" name="title" value="{{ $book->title }}" class="form-control">
            </div>

            <div class="form-group">
                <label>Author:</label>
                <input type="text" name="author" value="{{ $book->author }}" class="form-control">
            </div>

            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" class="form-control">{{ $book->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-update">Update</button>
        </form>
        <br>
        <a href="{{ route('books.index') }}">Back to List</a>
    </div>
</body>

</html>
