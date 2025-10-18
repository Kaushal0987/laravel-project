<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>header</title>
</head>
<body>
    <header>
        <nav>
            <h1>Header</h1>
            <a href="/applicant">All Applicant</a>
            <a href="/applicant/create">Create a new Applicant</a>
        </nav>
    </header>

    <main class="container">
        {{ $slot }}
    </main>
</body>
</html>