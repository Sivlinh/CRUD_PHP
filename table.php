<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Employee List</title>
</head>
<body>

<div class="container mt-4">
    <a href="InputTbl.php" class="btn btn-primary mb-3">Add Employee</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Age</th>
                <th>Email</th>
                <th>Position</th>
                <th>Salary</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include 'connection.php';

            $select = "SELECT * FROM tbl_employees";
            $execute = mysqli_query($con, $select);

            while ($row = mysqli_fetch_assoc($execute)) {
                echo '<tr>
                        <td> '. $row['ID'] .'</td>
                        <td>' .$row['Name']. '</td>
                        <td>' .$row['Gender']. '</td>
                        <td>' .$row['Age']. '</td>
                        <td>' .$row['Email']. '</td>
                        <td>' .$row['Position']. '</td>
                        <td>' .$row['Salary']. '</td>
                        <td>

                         <div class="d-flex justify-content-center gap-2">
               <form action="Delete.php" method="post">
                <input type="hidden" name="id" value=" '. $row['ID'],  '">
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
           <form action="Edit.php" method="get">
                <input type="hidden" name="ID" value=" '. $row['ID'],  '">
                
            <button class="btn btn-outline-warning">Edit</button>
            </div>
                        </td>

                      </tr>';
            }
            ?>
           
        </tbody>
    </table>
</div>

</body>
</html>
