<!DOCTYPE html>
<html>
<head>
    <title>Create Customer</title>
</head>
<body>

<h2>Create New Customer</h2>

<form method="POST" action="{{ route('customers.create') }}">
    @csrf

    First Name:<br>
    <input type="text" name="firstname"><br><br>

    Surname:<br>
    <input type="text" name="surname"><br><br>

    <button type="submit">Submit</button>
</form>

</body>
</html>