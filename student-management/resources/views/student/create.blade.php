<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

    <h2>Register New Student</h2>
    <p><a href="{{ route('student.index') }}">View Student Report</a></p>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form action="{{ route('student.store') }}" method="POST">
        @csrf

        <input type="text" name="Name" placeholder="Name" value="{{ old('Name') }}" required>
        @error('Name') <p>{{ $message }}</p> @enderror
        <br><br>

        <input type="text" name="FatherName" placeholder="Father Name" value="{{ old('FatherName') }}" required>
        @error('FatherName') <p>{{ $message }}</p> @enderror
        <br><br>

        <input type="email" name="Email" placeholder="Email" value="{{ old('Email') }}" required>
        @error('Email') <p>{{ $message }}</p> @enderror
        <br><br>

        <input type="text" name="Phone" placeholder="Phone" value="{{ old('Phone') }}" required>
        @error('Phone') <p>{{ $message }}</p> @enderror
        <br><br>

        <input type="text" name="job" placeholder="Job" value="{{ old('job') }}" required>
        @error('job') <p>{{ $message }}</p> @enderror
        <br><br>

        <textarea name="Address" placeholder="Address" required>{{ old('Address') }}</textarea>
        @error('Address') <p>{{ $message }}</p> @enderror
        <br><br>
        <button type="submit">Save Student</button>
    </form>

</body>
</html>