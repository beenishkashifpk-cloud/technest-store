<?php
require 'db.php';
header('Content-Type: application/json');
if (!isset($_SESSION['admin'])) { http_response_code(401); echo json_encode(['ok'=>false,'msg'=>'Login required']); exit; }

$fields = ['sku','name','category','brand','price','stock','rating','image_url','description','status'];
$action = $_POST['action'] ?? $_GET['action'] ?? 'list';
$vals = [];
foreach ($fields as $f) { $vals[$f] = trim($_POST[$f] ?? ''); }

// delete an uploaded image file from the uploads folder (ignores external URLs)
function remove_local($path) {
  if ($path && strpos($path, 'uploads/') === 0 && strpos($path, '..') === false && is_file(__DIR__ . '/' . $path)) {
    unlink(__DIR__ . '/' . $path);
  }
}

// save the uploaded image and return its path (or null if no new image was chosen)
function save_upload() {
  if (empty($_FILES['image']['name'])) return null;
  $f = $_FILES['image'];
  if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Image upload failed. Try a smaller image.');
  if ($f['size'] > 2 * 1024 * 1024) throw new RuntimeException('Image must be smaller than 2 MB.');
  $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, ['jpg','jpeg','png','gif','webp']) || !@getimagesize($f['tmp_name']))
    throw new RuntimeException('Only JPG, PNG, GIF or WEBP images are allowed.');
  $dir = __DIR__ . '/uploads';
  if (!is_dir($dir)) mkdir($dir, 0777, true);
  $name = uniqid('p_', true) . '.' . $ext;
  if (!move_uploaded_file($f['tmp_name'], "$dir/$name")) throw new RuntimeException('Could not save the image.');
  return 'uploads/' . $name;
}

try {
  if ($action === 'list') {
    echo json_encode(['data' => $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC)]);

  } elseif ($action === 'add') {
    $vals['image_url'] = save_upload() ?? '';
    $cols = implode(',', $fields);
    $ph = implode(',', array_map(fn($f) => ":$f", $fields));
    $pdo->prepare("INSERT INTO products ($cols) VALUES ($ph)")->execute($vals);
    echo json_encode(['ok'=>true]);

  } elseif ($action === 'update') {
    $id = (int)$_POST['id'];
    $old = $pdo->prepare('SELECT image_url FROM products WHERE id=?');
    $old->execute([$id]);
    $oldImg = $old->fetchColumn() ?: '';
    $new = save_upload();
    $vals['image_url'] = $new ?? $oldImg;          // keep old image if no new one chosen
    $set = implode(',', array_map(fn($f) => "$f=:$f", $fields));
    $vals['id'] = $id;
    $pdo->prepare("UPDATE products SET $set WHERE id=:id")->execute($vals);
    if ($new) remove_local($oldImg);
    echo json_encode(['ok'=>true]);

  } elseif ($action === 'delete') {
    $id = (int)$_POST['id'];
    $old = $pdo->prepare('SELECT image_url FROM products WHERE id=?');
    $old->execute([$id]);
    $oldImg = $old->fetchColumn();
    $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
    remove_local($oldImg);
    echo json_encode(['ok'=>true]);
  }
} catch (RuntimeException $e) {
  http_response_code(400);
  echo json_encode(['ok'=>false,'msg'=>$e->getMessage()]);
} catch (PDOException $e) {
  http_response_code(400);
  echo json_encode(['ok'=>false,'msg'=> $e->getCode()==23000 ? 'SKU already exists' : $e->getMessage()]);
}
