
<?php
require_once 'db.php';

$query = trim($_GET['q'] ?? '');
$results = [];

if ($query !== '') {
    $likeTerm = '%' . $query . '%';
    $stmt = $pdo->prepare("
        SELECT id, full_name, email, major, gpa
        FROM students
        WHERE full_name LIKE :q1 OR email LIKE :q2 OR major LIKE :q3
        ORDER BY id ASC
    ");
    $stmt->execute([
        ':q1' => $likeTerm,
        ':q2' => $likeTerm,
        ':q3' => $likeTerm
    ]);
    $results = $stmt->fetchAll();
} else {
    $stmt = $pdo->query("SELECT id, full_name, email, major, gpa FROM students ORDER BY id ASC");
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Students - Student Management System</title>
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
        <a href="search.php" class="nav-link active">Search</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="panel">
      <div class="panel-header">
        <h2>Search Students (by Name, Email, or Major)</h2>
      </div>

      <form method="GET" action="search.php" class="search-form">
        <input type="text" name="q" value="<?php echo e($query); ?>" placeholder="Type name, email, or major...">
        <button type="submit" class="btn">Search</button>
        <?php if ($query !== ''): ?>
          <a href="search.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
      </form>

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
            <?php if (empty($results)): ?>
              <tr>
                <td colspan="6" class="empty-msg">No matching students found.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($results as $student): ?>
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
    </section>
  </main>

</body>
</html>