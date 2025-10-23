<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<form action="belajarproses" method="post">
{{ csrf_field() }}
angka1 : <input type="text" name="angka1">
<br>
angka2 :<input type="text " name="angka2">
<input type="submit"value="simpan">
</body>
</html>