<!DOCTYPE html>
<html>

<head>
    <title>Add New Book</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="container">
        <h1>Add New Book</h1>
        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Title:</label>
                <input type="text" name="title" class="form-control">
            </div>

            <div class="form-group">
                <label>Author:</label>
                <input type="text" name="author" class="form-control">
            </div>

            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <button type="submit" class="btn btn-add">Save</button>
        </form>
        <br>
        <a href="{{ route('books.index') }}">Back to List</a>
    </div>
</body>

</html>
