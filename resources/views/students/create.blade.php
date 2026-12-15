<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
</head>

<body>

    <h2>Add New Student</h2>

    <form action="{{route('students.store')}}" method="POST">
        @csrf
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="phone">Phone:</label>
        <input type="text" name="phone" id="phone" required><br><br>

        <label for="course">Course:</label>
        <input type="text" name="course" id="course" required><br><br>

        <button type="submit">Submit Student</button>
    </form>

    <br>
    <a href="{{route('students.index')}}">Back</a>
</body>

</html>