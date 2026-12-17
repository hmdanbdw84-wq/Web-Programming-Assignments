
<?php
require_once 'db.php';

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    setFlash('error', 'Invalid student ID.');
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id, full_name, email, major, gpa FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('error', 'Student not found.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delStmt = $pdo->prepare("DELETE FROM students WHERE id = :id");
    $delStmt->execute([':id' => $id]);

    setFlash('success', 'Student deleted successfully.');
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Student - Student Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="header-inner">
      <div>
        <div class="site-title">Student Management System</div>
        <div class="site-subtitle">Abdelrahman Ismail Hamdan | hmdanbdw192004@gmail.com</div>
      </div>
      <nav class="nav-links">
        <a href="index.php" class="nav-link">Students</a>
        <a href="add.php" class="nav-link">Add Student</a>
        <a href="search.php" class="nav-link">Search</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="panel confirm-box">
      <div class="panel-header">
        <h2>Confirm Deletion</h2>
      </div>

      <p>Are you sure you want to delete this student record?</p>
      <p><strong>Name:</strong> <?php echo e($student['full_name']); ?></p>
      <p><strong>Email:</strong> <?php echo e($student['email']); ?></p>
      <p><strong>Major:</strong> <?php echo e($student['major']); ?></p>

      <form method="POST" action="delete.php?id=<?php echo (int)$id; ?>" class="confirm-actions">
        <button type="submit" class="btn btn-danger">Yes, Delete</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
      </form>
    </section>
  </main>

</body>
</html>