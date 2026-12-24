<?php

require_once __DIR__ . '/config/database.php';

// affiche with select
$req = $pdo->query("SELECT c.id , c.title , c.description ,c.trainer , c.price , cat.name FROM courses c INNER JOIN categories cat on c.category_id = cat.id WHERE c.status = 'published'");
$courses = $req->fetchAll();

$req2 = $pdo->query("SELECT cat.id , cat.name FROM categories cat");
$categories = $req2->fetchAll();
// foreach ($courses as $course) {
//     echo $course['title'];
// }
?>
<html>
    <h1>SkillNest Courses</h1>

    <form method="get">
    <select name="category_id">
        <option value="">All categories</option>
            <?php foreach ($categories as $category): ?>

        <option value="<?= $category['id']?>">
         <?= htmlspecialchars($category['name']) ?>
        </option>
    <?php endforeach; ?>
    </select>
    <button type="submit">Filter</button>
</form>

    <?php foreach ($courses as $course): ?>

        <h2><?= htmlspecialchars($course['title']) ?></h2>
        <p><?= htmlspecialchars($course['trainer']) ?></p>
        <p><?= htmlspecialchars($course['price']) ?></p>

    <?php endforeach; ?>

</html>
