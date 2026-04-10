<?php 
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $firstName = $_POST['firstName'] ?? '';
  $lastName = $_POST['lastName'] ?? '';
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  $passwordConfirm = $_POST['password_confirm'] ?? '';
  
  if (!str_contains($email, '@')) {
    echo json_encode(['status' => 'error', 'message' => 'Email должен содержать символ @']);
    exit;
  } 
  if ($password !== $passwordConfirm) {
    echo json_encode(['status'=> 'error', 'message'=> 'Пароли не совпадают']);
    exit;
  }
  $users = [
    ['id' => 1, 'name' => 'Алексей', 'email' => 'alex@test.ru'],
    ['id' => 2, 'name' => 'Ирина', 'email' => 'ira@example.com'],
    ['id' => 3, 'name' => 'Дмитрий', 'email' => 'admin@admin.com']
  ];
  $isFound = false;
  foreach ($users as $user) {
    if ($user['email'] === $email) {
      $isFound = true; 
      break;
    }
  }
  $logDir = __DIR__ . '/logs';
  if (!is_dir($logDir)) {
    mkdir($logDir, 0777, true);
  }
  $logFile = $logDir . '/registration.log';
  $timestamp = date('Y-m-d H:i:s');
  $resultStatus = $isFound ? "ALREADY_REGISTERED" : "SUCCESS_NEW_USER";
  $logEntry = "[$timestamp] Email: $email | Status: $resultStatus" . PHP_EOL; 
  file_put_contents($logFile, $logEntry, FILE_APPEND);
  if ($isFound) {
    echo json_encode([
      'status' => 'error',
      'message' => 'Пользователь с таким email уже зарегистрирован!'
    ]);
  } else {
    echo json_encode([
      'status' => 'success',
      'message' => 'Регистрация прошла успешно'
    ]);
  }
}