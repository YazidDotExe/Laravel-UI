<!DOCTYPE html>
<html>
    <head>
        <title>Document</title>
    </head>
    <body>
        <h1>Data from API:</h1>
        <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Login</th>
        </tr>
        @foreach($data as $user)
            <tr>
                <td>{{ $user['id'] }}</td>
                <td>{{ $user['name'] }}</td>
                <td>{{ $user['login'] }}</td>
            </tr>
        @endforeach
        </table>
    </body>
</html>