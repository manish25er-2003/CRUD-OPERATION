<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>


    <h2>Edit Student</h2>

    <form action="{{ route('students.update', $student->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <label>Name:</label>
        <input type="text" name="name"
            value="{{ $student->name }}">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
            value="{{ $student->email }}">
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone"
            value="{{ $student->phone }}">
        <br><br>

        <label>Course:</label>
        <input type="text" name="course"
            value="{{ $student->course }}">
        <br><br>

        <button type="submit">Update Student</button>

    </form>

    <br>
    <a href="{{ route('students.index') }}">Back</a>


</body>

</html>