<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bookstore_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, book_name, author, publication, price FROM catalogue";
$result = $conn->query($sql);

if (!$result) {
    die("Error in query: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Catalogue</title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #003C46, #006C73, #1CC5B7);
            color: #E8FFFB;
            text-align: center;
        }

        h1 {
            font-size: 38px;
            background: linear-gradient(90deg, #E8FFFB, #A9FFF4);
            -webkit-background-clip: text;
            color: transparent;
            font-weight: bold;
            margin-bottom: 25px;
        }

        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.35);
        }

        th {
            background: rgba(0, 0, 0, 0.35);
            color: #C8FFF7;
            padding: 14px;
            font-size: 18px;
        }

        td {
            padding: 12px;
            font-size: 17px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            color: #E8FFFB;
        }

        tr:nth-child(even) {
            background: rgba(255,255,255,0.08);
        }

        tr:hover {
            background: rgba(0,0,0,0.20);
            transition: 0.3s;
        }
    </style>

</head>
<body>

    <h1>Book Catalogue</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Book Name</th>
            <th>Author</th>
            <th>Publication</th>
            <th>Price</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row["id"]."</td>
                        <td>".$row["book_name"]."</td>
                        <td>".$row["author"]."</td>
                        <td>".$row["publication"]."</td>
                        <td>".$row["price"]."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No books found</td></tr>";
        }
        $conn->close();
        ?>
    </table>

</body>
</html>
