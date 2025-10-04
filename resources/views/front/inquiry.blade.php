
<!DOCTYPE html>
<html lang="en">
<head>
  <title> New Inquiry-KFI Inovasi Sdn Bhd </title>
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
        <h2>New Manpower Inquiry Received</h2>

        <p><strong>Company:</strong> {{ $inquiry->company_name }}</p>
        <p><strong>Industry:</strong> {{ $inquiry->industry }}</p>
        <p><strong>Location:</strong> {{ $inquiry->company_location }}</p>
        <p><strong>Contact Person:</strong> {{ $inquiry->contact_name }} ({{ $inquiry->designation }})</p>
        <p><strong>Email:</strong> {{ $inquiry->contact_email }}</p>
        <p><strong>Phone:</strong> {{ $inquiry->contact_phone }}</p>
        <p><strong>Manpower Type:</strong> {{ $inquiry->manpower_type }}</p>
        <p><strong>Number of Workers:</strong> {{ $inquiry->number_workers }}</p>
        <p><strong>Additional Notes:</strong> {{ $inquiry->additional_notes }}</p>
    </div>
</div>

</body>
</html>
