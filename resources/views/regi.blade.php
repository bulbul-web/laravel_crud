<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Playvanaa users | Registration</title>
</head>
<body>

	@if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

	<form action="{{ route('regi.store') }}" method="POST">
		@csrf

        <label>Name:</label><br>
        <input type="text" name="name"
               value="{{ old('name') }}" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email"
               value="{{ old('email') }}" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <label>Confirm Password:</label><br>
        <input type="password"
               name="password_confirmation" required>
        <br><br>

        <button type="submit">Register</button>
	</form>
</body>
</html>