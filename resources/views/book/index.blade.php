<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .action-buttons {
            white-space: nowrap;
        }
        .action-buttons a {
            color:#000;
            text-decoration:none;
        }
        .table-responsive {
            margin-top: 20px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Daftar Buku</h1>

        <!-- Message for success book added -->

        @if(session('success'))
            <div class="alert alert-success alert-dismissable fade-show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss='alert' aria-label="Close"></button>
            </div>
        @endif

        <!-- Message for failed book added -->

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
               <ul class="mb-0">
                    @foreach ($errors->all() as $item )
                        <li>{{ $item }}</li>
                    @endforeach
               </ul>
            </div>
        @endif

        <!-- Book Table Data -->

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Year Published</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($book as $book_data)
                    <!-- Book Data-->
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $book_data->title }}</td>
                        <td>{{ $book_data->author }}</td>
                        <td>{{ $book_data->year_published }}</td>
                        <td class="action-buttons">
                            <button class="btn btn-sm btn-warning">
                                <a href="{{ route('book.edit', ['id'=>$book_data->id]) }}"><i class="fas fa-edit"></i> EDIT</a>
                            </button>

                            {{-- Delete Form --}}
                            <form action="{{ route('book.delete', ['id'=>$book_data->id]) }}" method="POST" class="d-inline" >
                                @csrf

                                @method('delete')

                                <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt font-bold"></i> DELETE
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- Form to add Book (opsional) -->
        <div class="mt-4 p-3 bg-light rounded">
            <h3>{{ isset($book_detail)?'Edit Book':'Add New Book' }}</h3>
            <form action="{{ isset($book_detail)?route('book.update', ['id'=>$book_detail->id]):route('book.store') }}" method="post">
                @csrf

                @isset($book_detail)
                    @method('PUT')
                @endisset
                    
                <div class="mb-3">
                    <label for="title" class="form-label">Book Title</label autofocus>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $book_detail->title??'') }}" required>
                </div>
                <div class="mb-3">
                    <label for="author" class="form-label" autofocus>Author</label>
                    <input type="text" class="form-control" id="author" name="author" value="{{ old('author', $book_detail->author??'') }}" required>
                </div>
                <div class="mb-3">
                    <label for="year_published" class="form-label" autofocus>Year Published</label>
                    <input type="number" class="form-control" id="year_published" name="year_published" min="1900" max="2099" value="{{ old('year_published', $book_detail->year_published??'') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">SAVE</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>