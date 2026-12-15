<?php

function formatDuration($weeks) {
  return (int) $weeks === 1 ? "1 week" : (int) $weeks . " weeks";
}

function e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function courseImage(array $row) {
  if (!empty($row['ThumbnailFile'])) {
    return 'uploads/' . rawurlencode($row['ThumbnailFile']);
  }
  return $row['Image'] !== '' ? $row['Image'] : 'Assets/placeholder.png';
}

function validateCourse(PDO $pdo, array $post, array &$errors) {
  $v = [
    'title'       => trim($post['title'] ?? ''),
    'description' => trim($post['description'] ?? ''),
    'alt'         => trim($post['alt'] ?? ''),
    'link'        => trim($post['link'] ?? ''),
    'weeks'       => filter_var($post['weeks'] ?? '', FILTER_VALIDATE_INT),
    'category'    => filter_var($post['category_id'] ?? '', FILTER_VALIDATE_INT),
    'level'       => filter_var($post['level_id'] ?? '', FILTER_VALIDATE_INT),
  ];

  if ($v['title'] === '' || mb_strlen($v['title']) > 100) {
    $errors[] = 'Title is required (maximum 100 characters).';
  }
  if ($v['description'] === '' || mb_strlen($v['description']) > 1000) {
    $errors[] = 'Description is required (maximum 1000 characters).';
  }
  if ($v['alt'] === '' || mb_strlen($v['alt']) > 150) {
    $errors[] = 'Image description (alt text) is required (maximum 150 characters).';
  }
  $scheme = strtolower((string) parse_url($v['link'], PHP_URL_SCHEME));
  if ($v['link'] === '' || mb_strlen($v['link']) > 255 || !filter_var($v['link'], FILTER_VALIDATE_URL)
      || !in_array($scheme, ['http', 'https'], true)) {
    $errors[] = 'Link is required and must be a valid http(s) URL (maximum 255 characters).';
  }
  if ($v['weeks'] === false || $v['weeks'] < 1 || $v['weeks'] > 52) {
    $errors[] = 'Duration must be a whole number of weeks from 1 to 52.';
  }
  foreach ([['category', 'categories', 'CategoryID', 'category'], ['level', 'levels', 'LevelID', 'level']] as [$key, $table, $col, $label]) {
    if ($v[$key] === false || $v[$key] < 1) {
      $errors[] = "Please choose a valid $label.";
    } else {
      $check = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE $col = :id"); // fixed names, bound value
      $check->execute(['id' => $v[$key]]);
      if (!$check->fetchColumn()) {
        $errors[] = "Please choose an existing $label.";
      }
    }
  }
  return $v;
}

function validateUpload($file, array &$errors) {
  $maxSize = 2 * 1024 * 1024;
  $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

  if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
    return null;
  }
  if ($file['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'The upload failed. Please try again.';
  } elseif ($file['size'] > $maxSize) {
    $errors[] = 'File is too large (maximum 2 MB).';
  } else {
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']); // the real type
    if (isset($allowed[$mime])) {
      return $allowed[$mime];
    }
    $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
  }
  return null;
}

function moveUpload(array $file, $ext, array &$errors) {
  $name = bin2hex(random_bytes(16)) . '.' . $ext;
  $path = __DIR__ . '/uploads/' . $name;
  if (!move_uploaded_file($file['tmp_name'], $path)) {
    $errors[] = 'The image could not be saved.';
    return null;
  }
  return [$name, $path];
}

function deleteUpload($filename) {
  if (!empty($filename)) {
    $path = __DIR__ . '/uploads/' . basename($filename);
    if (is_file($path)) {
      unlink($path);
    }
  }
}
