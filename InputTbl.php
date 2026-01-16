<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Employee Form</title>
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg rounded-4 w-100" style="max-width: 500px;">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
            <h4 class="mb-0">Employee Information</h4>
        </div>

        <div class="card-body p-4">
            <form action="Insert.php" method="post">

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" placeholder="Enter age">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <input type="text" name="position" class="form-control" placeholder="Enter position">
                </div>

                <div class="mb-4">
                    <label class="form-label">Salary</label>
                    <input type="number" name="salary" class="form-control" placeholder="Enter salary">
                </div>

                <div class="d-grid">
                    <button type="submit" name="submit" class="btn btn-primary">
                        Submit
                    </button>
                </div>

                <div class="text-center mt-3">
                    <a href="table.php" class="text-decoration-none">
                        View Employee Table
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>
