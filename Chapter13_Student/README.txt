WEBD166 | CHAPTER 13 — PUTTING IT ALL TOGETHER

This is a LOCAL PHP and MySQL project. GitHub stores the source code but DOES NOT run PHP or MySQL.

SETUP
1. Move this project folder into your local PHP server's document root (such as XAMPP htdocs).
2. In phpMyAdmin create a database named myquotes.
3. Import database/webd166_final_quotes.sql into that database. Import once; a second import adds duplicate sample rows.
4. Open includes/db_connect.php and update the connection values for your LOCAL environment.
5. Run http://localhost/YOUR-FOLDER/index.php through a PHP server (not file://).
6. Demo login for LOCAL classroom testing: admin@example.com / classdemo.
7. Test latest, random, favorite, add, edit, delete, and logout.
8. Only commit code and non-sensitive sample SQL to GitHub. NEVER upload working passwords or a private database export.

FILES
index.php, login.php, logout.php, add_quote.php, edit_quote.php, delete_quote.php,
view_quotes.php, view_favorites.php, includes/functions.php,
includes/db_connect.php, templates/header.html, templates/footer.html,
css/style.css, database/webd166_final_quotes.sql.

IMPORTANT TEACHING SCOPE
- Uses mysqli procedural functions, familiar form handling, simple session login, and basic conditionals.
- Uses MySQLi prepared statements with ?, mysqli_prepare(), mysqli_stmt_bind_param(),
  and mysqli_stmt_execute() for add/edit/delete and quote lookups by ID.
- SELECT queries without user-supplied values use ordinary mysqli_query().
- mysqli_stmt_get_result() requires mysqlnd, included in common local PHP installations such as XAMPP.
- This is a LOCAL classroom demonstration, not production-ready authentication or a public deployed PHP site.
- Real public sites also need secure authentication, credential management, and CSRF protection.

STUDENT WORK:
Open STUDENT_START_HERE.md and complete all TODO sections before GitHub submission.
