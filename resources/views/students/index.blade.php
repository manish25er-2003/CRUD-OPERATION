<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h2>Student CRUD OPERATION</h2>

    <a href="{{ route('students.create')}}">Add New Student<

            a>
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                    </tr>
                </thead>


                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>{{ $student->course }}</td>

                        <td>
                            <!-- <a href="{{route('students.edit', $student->id)}}}">Edit</a> -->


                            <a href="{{ route('students.edit', $student->id) }}">
                                Edit
                            </a>
                            <form action="{{route('students.destroy', $student->id)}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                        </td>
                    </tr>
                    @endforeach

                </tbody>

            </table>
</body>

</html>