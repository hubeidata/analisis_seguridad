<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PDF Demo in Laravel 7</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
 
        .header {
            position: fixed;
            top: 0cm;
            left: 0cm;
            right: 0cm;
            height: 2cm;
            background-color: #2a0927;
            color: white;
            text-align: center;
            line-height: 30px;
        }
 
        .footer {
            position: fixed;
            bottom: 0cm;
            left: 0cm;
            right: 0cm;
            height: 2cm;
            background-color: #2a0927;
            color: white;
            text-align: center;
            line-height: 35px;
        }
    </style>
  </head>
  <body>
    <header>
        <h1>adasdasdasdasd.net</h1>
    </header>

    <main>
    <table class="table table-bordered">
    <thead>
      <tr class="table-danger">
        <td>id</td>
        <td>cip</td>
      </tr>
      </thead>
      <tbody>
        @foreach ($employee as $data)
        <tr>
            <td>{{ $data->id_parte }}</td>
            <td>{{ $data->cip }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
    </main>

    <footer>
        <h1>www.asdadadasdasd.net</h1>
    </footer>
  </body>
</html>