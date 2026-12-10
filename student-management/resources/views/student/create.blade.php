<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

    <h2>Register New Student</h2>

   <form action="{{ route('student.store') }}" method="POST">
    @csrf

        <input type="text" name="Name" placeholder="Name"><br><br>

        <input type="text" name="FatherName" placeholder="Father Name"><br><br>

        <input type="email" name="Email" placeholder="Email"><br><br>

        <input type="text" name="Phone" placeholder="Phone"><br><br>

        <input type="text" name="job" placeholder="Job"><br><br>

        <textarea name="Address" placeholder="Address"></textarea><br><br>

        <button type="submit">Save Student</button>
    </form>

</body>
</html>