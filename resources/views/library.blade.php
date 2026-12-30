
<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
</head>
<body>

    <h1>Library Management System</h1>

    <h2>Available Books</h2>

    <ul>
        @foreach($books as $book)
            <li>{{ $book }}</li>
        @endforeach
    </ul>

</body>
</html>
