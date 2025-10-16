<!DOCTYPE html> 
<html> 
<head> 
    <title>Books</title> 
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head> 
<body> 
<div class="container">
    <h1>Tugas responsi Tech Stack</h1> 
    <h2>Books List</h2> 
    <a href="{{ route('books.create') }}" class="btn btn-add">Add New Book</a> 
    
    <table> 
        <thead>
            <tr> 
                <th>Title</th> 
                <th>Author</th> 
                <th>Description</th> 
                <th>Actions</th> 
            </tr> 
        </thead>
        <tbody>
            @foreach ($books as $book) 
                <tr> 
                    <td>{{ $book->title }}</td> 
                    <td>{{ $book->author }}</td> 
                    <td>{{ $book->description }}</td> 
                    <td> 
                        <a href="{{ route('books.edit', $book->id) }}" class="action-edit">Edit</a> 
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');"> 
                            @csrf 
                            @method('DELETE') 
                            <button type="submit" class="action-delete">Delete</button> 
                        </form> 
                    </td> 
                </tr> 
            @endforeach 
        </tbody>
    </table> 
</div>
</body> 
</html>