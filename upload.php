<!DOCTYPE html>
<html>
<head>
  <title>Upload Test</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3>Upload Required Documents</h3>
    <form action="upload_test.php" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Birth Certificate</label>
        <input type="file" name="document_birth" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Good Moral</label>
        <input type="file" name="document_moral" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>
</body>
</html>
