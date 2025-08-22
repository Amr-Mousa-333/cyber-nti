<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = "localhost";
$user = "root";
$pass = "";
$db   = "amr";

try {
    $conn = new mysqli("127.0.0.1", "root", "", "amr", 3306);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("❌ لم يتم الاتصال بقاعدة البيانات: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['link'])) {
    $link = trim($_POST['link']);
    if (!empty($link)) {
        $stmt = $conn->prepare("INSERT INTO links (link) VALUES (?)");
        $stmt->bind_param("s", $link);
        $stmt->execute();
        $stmt->close();
    }
}

$result = $conn->query("SELECT id, link FROM links ORDER BY id DESC");
$conn->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>لوحة الروابط</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #eef2f3, #d9e4f5);
      min-height: 100vh;
      transition: all 0.3s ease-in-out;
    }
    .navbar {
      border-radius: 0 0 20px 20px;
    }
    .card {
      border-radius: 15px;
      transition: all 0.3s ease-in-out;
    }
    .list-group-item {
      border-radius: 10px;
      margin-bottom: 8px;
      transition: transform 0.2s, background 0.3s;
    }
    .list-group-item:hover {
      transform: scale(1.02);
      background-color: #f8f9fa;
    }
    footer {
      margin-top: 40px;
      padding: 20px;
      background: #212529;
      color: #fff;
      text-align: center;
      border-radius: 20px 20px 0 0;
      transition: all 0.3s ease-in-out;
    }

    body.dark {
      background: linear-gradient(to right, #1e1e2f, #2c2c3c);
      color: #ddd;
    }
    body.dark .navbar {
      background-color: #111 !important;
    }
    body.dark .card {
      background: #2a2a3a;
      color: #eee;
    }
    body.dark .list-group-item {
      background: #3a3a4a;
      color: #eee;
    }
    body.dark .list-group-item:hover {
      background: #44445a;
    }
    body.dark footer {
      background: #111;
    }
    body.dark .btn-outline-primary {
      border-color: #bbb;
      color: #bbb;
    }
    body.dark .btn-outline-primary:hover {
      background: #555;
      color: #fff;
    }
  </style>
</head>
<body>

<!-- 🔹 Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand fw-bold" href="#" id="title">لوحة الروابط</a>
    <div class="d-flex gap-2">
      <select id="languageSwitcher" class="form-select form-select-sm">
        <option value="ar" selected>العربية</option>
        <option value="en">English</option>
      </select>
      <button id="themeToggle" class="btn btn-sm btn-light">🌙</button>
    </div>
  </div>
</nav>

<!-- 🔹 Tabs -->
<div class="container mt-4">
  <ul class="nav nav-pills mb-3 justify-content-center" id="pills-tab" role="tablist">
    <li class="nav-item">
      <button class="nav-link active" id="tab-home" data-bs-toggle="pill" data-bs-target="#pills-home" type="button">الرئيسية</button>
    </li>
    <li class="nav-item">
      <button class="nav-link" id="tab-profile" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button">البروفايل</button>
    </li>
    <li class="nav-item">
      <button class="nav-link" id="tab-contact" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button">تواصل</button>
    </li>
  </ul>

  <div class="tab-content" id="pills-tabContent">
    <!-- 🏠 Home Tab -->
    <div class="tab-pane fade show active" id="pills-home">
      <div class="row justify-content-center">
        <div class="col-lg-8">

          <!-- إدخال الرابط -->
          <div class="card shadow-lg mb-4">
            <div class="card-header bg-success text-white text-center" id="add-link-title">
              أضف رابط جديد
            </div>
            <div class="card-body">
              <form method="POST" action="">
                <div class="input-group">
                  <input type="url" name="link" class="form-control" placeholder="ادخل الرابط ..." required id="input-placeholder">
                  <button type="submit" class="btn btn-success" id="save-btn">حفظ</button>
                </div>
              </form>
            </div>
          </div>

          <!-- عرض الروابط -->
          <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center" id="list-title">
              قائمة الروابط
            </div>
            <div class="card-body" id="links-list">
              <?php if ($result->num_rows > 0): ?>
                <ul class="list-group">
                  <?php while ($row = $result->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                      <span class="text-truncate" style="max-width: 70%;">
                        <?= htmlspecialchars($row['link']) ?>
                      </span>
                      <a href="<?= htmlspecialchars($row['link']) ?>" target="_blank" class="btn btn-outline-primary btn-sm" id="open-btn">
                        فتح
                      </a>
                    </li>
                  <?php endwhile; ?>
                </ul>
              <?php else: ?>
                <div class="alert alert-warning text-center" id="no-links">لا توجد روابط حتى الآن</div>
              <?php endif; ?>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!--  Profile Tab -->
    <div class="tab-pane fade" id="pills-profile">
      <div class="card shadow-lg">
        <div class="card-body text-center">
          <h4 id="profile-title">البروفايل</h4>
          <p id="profile-desc">هنا  إضافة بيانات المستخدم أو الإعدادات.</p>
        </div>
      </div>
    </div>

    <!--  Contact Tab -->
    <div class="tab-pane fade" id="pills-contact">
      <div class="card shadow-lg">
        <div class="card-body text-center">
          <h4 id="contact-title">تواصل معنا</h4>
          <p id="contact-email">moamrmousa333@gmail.com</p>
          <p id="contact-phone">01100386004</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 🔹 Footer -->
<footer>
  <p id="footer-text">© <?= date("Y") ?> - جميع الحقوق محفوظة</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // 🔄 التبديل بين اللغة
  const translations = {
    ar: {
      title: "لوحة الروابط",
      home: "الرئيسية",
      profile: "البروفايل",
      contact: "تواصل",
      addLink: "أضف رابط جديد",
      input: "ادخل الرابط ...",
      save: "حفظ",
      list: "قائمة الروابط",
      open: "فتح",
      noLinks: "لا توجد روابط حتى الآن",
      profileTitle: "البروفايل",
      profileDesc: "هنا يمكن إضافة بيانات المستخدم أو الإعدادات.",
      contactTitle: "تواصل معنا",
      footer: "© " + new Date().getFullYear() + " - جميع الحقوق محفوظة"
    },
    en: {
      title: "Links Dashboard",
      home: "Home",
      profile: "Profile",
      contact: "Contact",
      addLink: "Add New Link",
      input: "Enter link ...",
      save: "Save",
      list: "Links List",
      open: "Open",
      noLinks: "No links yet",
      profileTitle: "Profile",
      profileDesc: "Here you can add user details or settings.",
      contactTitle: "Contact Us",
      footer: "© " + new Date().getFullYear() + " - All Rights Reserved"
    }
  };

  const switcher = document.getElementById("languageSwitcher");
  switcher.addEventListener("change", function () {
    const lang = switcher.value;
    document.getElementById("title").innerText = translations[lang].title;
    document.getElementById("tab-home").innerText = translations[lang].home;
    document.getElementById("tab-profile").innerText = translations[lang].profile;
    document.getElementById("tab-contact").innerText = translations[lang].contact;
    document.getElementById("add-link-title").innerText = translations[lang].addLink;
    document.getElementById("input-placeholder").placeholder = translations[lang].input;
    document.getElementById("save-btn").innerText = translations[lang].save;
    document.getElementById("list-title").innerText = translations[lang].list;

    let openBtns = document.querySelectorAll("#open-btn");
    openBtns.forEach(btn => btn.innerText = translations[lang].open);

    let noLinks = document.getElementById("no-links");
    if (noLinks) noLinks.innerText = translations[lang].noLinks;

    document.getElementById("profile-title").innerText = translations[lang].profileTitle;
    document.getElementById("profile-desc").innerText = translations[lang].profileDesc;
    document.getElementById("contact-title").innerText = translations[lang].contactTitle;
    document.getElementById("footer-text").innerText = translations[lang].footer;

    if (lang === "ar") {
      document.documentElement.setAttribute("dir", "rtl");
      document.documentElement.setAttribute("lang", "ar");
    } else {
      document.documentElement.setAttribute("dir", "ltr");
      document.documentElement.setAttribute("lang", "en");
    }
  });

  const themeToggle = document.getElementById("themeToggle");
  themeToggle.addEventListener("click", function () {
    document.body.classList.toggle("dark");
    if (document.body.classList.contains("dark")) {
      themeToggle.innerText = "☀️";
      themeToggle.innerText = "🌙";
    }
  });
</script>
</body>
</html>
