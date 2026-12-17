
<?php
require_once 'db.php';

$perPage = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

$countStmt = $pdo->query("SELECT COUNT(*) FROM students");
$totalStudents = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalStudents / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT id, full_name, email, major, gpa, created_at FROM students ORDER BY id ASC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Management System - Students List</title>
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
        <a href="index.php" class="nav-link active">Students</a>
        <a href="add.php" class="nav-link">Add Student</a>
        <a href="search.php" class="nav-link">Search</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php displayFlash(); ?>

    <section class="panel">
      <div class="panel-header">
        <h2>Students List (Total: <?php echo $totalStudents; ?>)</h2>
        <a href="add.php" class="btn">+ Add New Student</a>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Full Name</th>
              <th>Email</th>
              <th>Major</th>
              <th>GPA</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($students)): ?>
              <tr>
                <td colspan="6" class="empty-msg">No students found.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($students as $student): ?>
                <tr>
                  <td><?php echo e($student['id']); ?></td>
                  <td><?php echo e($student['full_name']); ?></td>
                  <td><?php echo e($student['email']); ?></td>
                  <td><?php echo e($student['major']); ?></td>
                  <td><?php echo e(number_format((float)$student['gpa'], 2)); ?></td>
                  <td class="actions-cell">
                    <a href="edit.php?id=<?php echo (int)$student['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                    <a href="delete.php?id=<?php echo (int)$student['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($totalPages > 1): ?>
        <div class="pagination">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="index.php?page=<?php echo $i; ?>" class="page-link <?php echo ($i === $page) ? 'active' : ''; ?>">
              <?php echo $i; ?>
            </a>
          <?php endfor; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>

</body>
</html>