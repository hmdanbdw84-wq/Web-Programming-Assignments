
<?php
$profiles = [
    [
        "name" => "Abdelrahman Ismail Hamdan",
        "major" => "Smart Systems & Computer Engineering",
        "university" => "Al-Aqsa University",
        "email" => "hmdanbdw192004@gmail.com",
        "city" => "Gaza, Palestine",
        "skills" => ["HTML5", "CSS3", "JavaScript", "PHP", "Java", "Python", "Linux"]
    ],
    [
        "name" => "Tariq Mahmoud Salem",
        "major" => "Computer Science",
        "university" => "Al-Aqsa University",
        "email" => "tariq.salem@example.com",
        "city" => "Khan Yunis, Palestine",
        "skills" => ["PHP", "MySQL", "Git", "Problem Solving"]
    ],
    [
        "name" => "Noor Hani Mansour",
        "major" => "Information Technology",
        "university" => "Al-Aqsa University",
        "email" => "noor.mansour@example.com",
        "city" => "Gaza, Palestine",
        "skills" => ["HTML", "CSS", "Networking", "Linux"]
    ]
];

$selectedIndex = isset($_GET["profile"]) ? (int)$_GET["profile"] : 0;
if (!array_key_exists($selectedIndex, $profiles)) {
    $selectedIndex = 0;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $customName = trim($_POST["name"] ?? "");
    $customMajor = trim($_POST["major"] ?? "");
    $customUniversity = trim($_POST["university"] ?? "");
    $customEmail = trim($_POST["email"] ?? "");
    $customCity = trim($_POST["city"] ?? "");
    $rawSkills = trim($_POST["skills"] ?? "");

    if ($customName !== "" && $customEmail !== "") {
        $skillsArray = [];
        if ($rawSkills !== "") {
            $parts = explode(",", $rawSkills);
            foreach ($parts as $item) {
                $cleanSkill = trim($item);
                if ($cleanSkill !== "") {
                    $skillsArray[] = $cleanSkill;
                }
            }
        }

        $profiles[] = [
            "name" => htmlspecialchars($customName),
            "major" => htmlspecialchars($customMajor !== "" ? $customMajor : "Smart Systems & Computer Engineering"),
            "university" => htmlspecialchars($customUniversity !== "" ? $customUniversity : "Al-Aqsa University"),
            "email" => htmlspecialchars($customEmail),
            "city" => htmlspecialchars($customCity !== "" ? $customCity : "Gaza, Palestine"),
            "skills" => $skillsArray
        ];
        $selectedIndex = count($profiles) - 1;
    }
}

function renderSkillsList($skills) {
    if (empty($skills)) {
        return "<span class='skill-item'>No skills listed</span>";
    }
    $output = "";
    foreach ($skills as $skill) {
        $output .= "<span class='skill-item'>" . htmlspecialchars($skill) . "</span>";
    }
    return $output;
}

function renderProfileCard($profile) {
    $html = "<div class='card'>";
    $html .= "<h2>" . htmlspecialchars($profile["name"]) . "</h2>";
    $html .= "<p><strong>Major:</strong> " . htmlspecialchars($profile["major"]) . "</p>";
    $html .= "<p><strong>University:</strong> " . htmlspecialchars($profile["university"]) . "</p>";
    $html .= "<p><strong>Email:</strong> " . htmlspecialchars($profile["email"]) . "</p>";
    $html .= "<p><strong>Location:</strong> " . htmlspecialchars($profile["city"]) . "</p>";
    $html .= "<div class='skills-box'><strong>Skills:</strong><div class='skills-list'>" . renderSkillsList($profile["skills"]) . "</div></div>";
    $html .= "</div>";
    return $html;
}

$activeProfile = $profiles[$selectedIndex];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile Card Generator - Abdelrahman Hamdan</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="container">
    <h1>Profile Card Generator</h1>
    <p class="subtitle">Al-Aqsa University - Web Programming 1 (PHP Arrays, Functions &amp; Loops)</p>

    <div class="selector-bar">
      <span>Saved Profiles:</span>
      <?php
      for ($i = 0; $i < count($profiles); $i++) {
          $activeClass = ($i === $selectedIndex) ? "active-btn" : "";
          echo "<a href='?profile=" . $i . "' class='profile-link " . $activeClass . "'>" . htmlspecialchars($profiles[$i]["name"]) . "</a>";
      }
      ?>
    </div>

    <?php echo renderProfileCard($activeProfile); ?>

    <form method="POST" action="" class="card form-card">
      <h3>Create Custom Profile Card</h3>

      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="Abdelrahman Ismail Hamdan" required>
      </div>

      <div class="form-group">
        <label for="major">Major</label>
        <input type="text" id="major" name="major" value="Smart Systems &amp; Computer Engineering">
      </div>

      <div class="form-group">
        <label for="university">University</label>
        <input type="text" id="university" name="university" value="Al-Aqsa University">
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="hmdanbdw192004@gmail.com" required>
      </div>

      <div class="form-group">
        <label for="city">Location</label>
        <input type="text" id="city" name="city" value="Gaza, Palestine">
      </div>

      <div class="form-group">
        <label for="skills">Skills (separated by commas)</label>
        <input type="text" id="skills" name="skills" value="HTML, CSS, JavaScript, PHP, Networking">
      </div>

      <button type="submit">Generate Card</button>
    </form>
  </div>

</body>
</html>