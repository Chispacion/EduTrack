<?php
function load_users($path){
  if (!file_exists($path)) return [];
  $json = file_get_contents($path);
  $arr = json_decode($json, true);
  return is_array($arr) ? $arr : [];
}

function save_users($path, $users){
  file_put_contents($path, json_encode(array_values($users), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

function load_students($path){
  if (!file_exists($path)) return [];
  $j = file_get_contents($path);
  $arr = json_decode($j, true);
  return is_array($arr) ? $arr : [];
}

function save_students($path, $data){
  file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

// Constantes de rutas
define('CONFIG_PATH', __DIR__ . '/../config');
define('USERS_FILE', CONFIG_PATH . '/users.json');
define('STUDENTS_FILE', CONFIG_PATH . '/students.json');
?>