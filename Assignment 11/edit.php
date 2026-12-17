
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

$fullName = $student['full_name'];
$email = $student['email'];
$major = $student['major'];
$gpa = $student['gpa'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $major = trim($_POST['major'] ?? '');
    $gpa = trim($_POST['gpa'] ?? '');

    if ($fullName === '') {
        $errors[] = 'Full name is required.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }

    if ($major === '') {
        $errors[] = 'Major is required.';
    }

    if ($gpa === '' || !is_numeric($gpa) || (float)$gpa < 0 || (float)$gpa > 4) {
        $errors[] = 'GPA must be a number between 0.00 and 4.00.';
    }

    if (empty($errors)) {
        try {
            $updateStmt = $pdo->prepare("UPDATE students SET full_name = :full_name, email = :email, major = :major, gpa = :gpa WHERE id = :id");
            $updateStmt->execute([
                ':full_name' => $fullName,
                ':email' => $email,
                ':major' => $major,
                ':gpa' => (float)$gpa,
                ':id' => $id
            ]);

            setFlash('success', 'Student updated successfully.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'This email address is already used by another student.';
            } else {
                $errors[] = 'Failed to update student.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Student - Student Management System</title>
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
    <?php if (!empty($errors)): ?>
      <div class="alert alert-error">
        <?php foreach ($errors as $err): ?>
          <div><?php echo e($err); ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <section class="panel">
      <div class="panel-header">
        <h2>Edit Student #<?php echo (int)$id; ?></h2>
        <a href="index.php" class="btn btn-secondary">Back to List</a>
      </div>

      <form method="POST" action="edit.php?id=<?php echo (int)$id; ?>">
        <div class="form-group">
          <label for="full_name">Full Name</label>
          <input type="text" id="full_name" name="full_name" value="<?php echo e($fullName); ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" value="<?php echo e($email); ?>" required>
        </div>

        <div class="form-group">
          <label for="major">Major</label>
          <input type="text" id="major" name="major" value="<?php echo e($major); ?>" required>
        </div>

        <div class="form-group">
          <label for="gpa">GPA (0.00 - 4.00)</label>
          <input type="number" id="gpa" name="gpa" step="0.01" min="0" max="4" value="<?php echo e($gpa); ?>" required>
        </div>

        <button type="submit" class="btn">Update Student</button>
      </form>
    </section>
  </main>

</body>
</html>