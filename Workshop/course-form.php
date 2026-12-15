<?php if ($errors): ?>
  <ul class="errors">
  <?php foreach ($errors as $error): ?>
    <li><?= e($error) ?></li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="100" value="<?= e($v['title']) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4" maxlength="1000"><?= e($v['description']) ?></textarea>

  <label for="category_id">Category</label>
  <select id="category_id" name="category_id">
    <option value="">-- Choose a category --</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= (int) $c['CategoryID'] ?>"
        <?= (int) $c['CategoryID'] === $v['category'] ? 'selected' : '' ?>>
        <?= e($c['CategoryName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="level_id">Level</label>
  <select id="level_id" name="level_id">
    <option value="">-- Choose a level --</option>
    <?php foreach ($levels as $l): ?>
      <option value="<?= (int) $l['LevelID'] ?>"
        <?= (int) $l['LevelID'] === $v['level'] ? 'selected' : '' ?>>
        <?= e($l['LevelName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="weeks">Duration (weeks)</label>
  <input type="number" id="weeks" name="weeks" min="1" max="52" value="<?= e($v['weeks'] === false ? '' : $v['weeks']) ?>">

  <label for="link">Link</label>
  <input type="url" id="link" name="link" maxlength="255" value="<?= e($v['link']) ?>">

  <label for="alt">Image description (alt text)</label>
  <input type="text" id="alt" name="alt" maxlength="150" value="<?= e($v['alt']) ?>">

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <button type="submit" class="button"><?= e($submitLabel) ?></button>
  <a href="index.php">Cancel</a>
</form>
