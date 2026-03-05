<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=@, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f4f4f9;
            padding: 20px;
        }

        .notes-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .note-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 20px;
            width: 250px;
            border-top: 5px solid #4a90e2;
        }

        .note-card h3 {
            margin: 0 0 10px 0;
            color: #333;
        }

        .note-card p {
            font-size: 14px;
            color: #666;
            margin: 5px 0;
        }

        .status {
            display: inline-block;
            margin-top: 10px;
            font-weight: bold;
            font-size: 12px;
            color: #4a90e2;
        }

        .author {
            display: block;
            margin-top: 15px;
            font-style: italic;
            font-size: 12px;
            text-align: right;
            color: #999;
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>