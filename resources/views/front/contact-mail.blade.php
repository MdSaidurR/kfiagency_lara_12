<!DOCTYPE html>
<html lang="en">
<head>
  <title> KFI Inovasi Sdn Bhd </title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
 td {
    padding-top: 5px; /* Adds padding like <p> tag's spacing */
    padding-bottom: 5px;

    padding-left: 20px;
    padding-right: 20px; /* Adds space below the content inside the cell */
}

.card{
    padding: 50px;
    background-color: #FFFAFA;
}

.left-coloum{
    font-size: 16px;
    font-weight:800;
    font-family: 'Georgia', serif;
}

</style>


</head>
<body>

<div class="container my-1">
    <div class="card">
        <h2>Email From Clients VIA Website </h2>
        <p><strong>Name:</strong> {{ $name}}</p>
        <p><strong>Email:</strong> {{ $email }}</p>
        <p><strong>Phone:</strong> {{ $phone}}</p>
        <p><strong>Subject:</strong> {{ $subject}}</p>
        <p><strong>Message:</strong><br>{{ $description }}</p>
    </div>
</div>

</body>
</html>
