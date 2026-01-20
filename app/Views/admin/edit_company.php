<!DOCTYPE html>
<html>
<head>
    <title>Edit Company</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .navbar { background: #2c3e50; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; margin-left: 30px; text-decoration: none; }
        .container { max-width: 600px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #2c3e50; font-weight: bold; }
        input[type="text"], input[type="email"], select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        input[type="text"]:focus, input[type="email"]:focus, select:focus { outline: none; border-color: #3498db; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px; }
        .btn-save { background: #27ae60; color: white; }
        .btn-save:hover { background: #229954; }
        .btn-cancel { background: #95a5a6; color: white; text-decoration: none; display: inline-block; }
        .btn-cancel:hover { background: #7f8c8d; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Edit Company</h2>
        <div>
            <a href="/internship_portal/index.php/admin/dashboard">Dashboard</a>
            <a href="/internship_portal/index.php/admin/logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <form method="POST" action="/internship_portal/index.php/admin/updateCompany/<?= $company['id']; ?>">
            <div class="form-group">
                <label>Company ID</label>
                <input type="text" value="<?= $company['id']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Name</label>
                <input type="text" value="<?= $company['name']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" value="<?= $company['email']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="active" <?= $company['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="blocked" <?= $company['status'] == 'blocked' ? 'selected' : ''; ?>>Blocked</option>
                </select>
            </div>

            <button type="submit" class="btn btn-save">Update</button>
            <a href="/internship_portal/index.php/admin/companies" class="btn btn-cancel">Cancel</a>
        </form>
    </div>
</body>
</html>
