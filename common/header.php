<?php
require_once __DIR__ . '/config.php';
$pageTitle = $pageTitle ?? SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;600;700&family=Noto+Sans+Devanagari:wght@400;600;700&family=Noto+Sans+Arabic:wght@400;600&family=Noto+Sans+SC:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Noto Sans','Noto Sans Devanagari','Noto Sans Arabic','Noto Sans SC',sans-serif; }
    .ua-badge { display:inline-flex; align-items:center; gap:4px; border-radius:999px; padding:2px 8px; font-size:12px; font-weight:700; }
    .ua-msg { margin-top: 6px; font-size: 13px; }
    .ua-valid { color: #047857; }
    .ua-invalid { color: #b42318; }
  </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">
<nav class="bg-white border-b border-slate-200 sticky top-0 z-20">
  <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
    <a href="index.php" class="font-bold text-indigo-700 text-xl flex items-center gap-2">
      <i class="fa-solid fa-globe"></i> UAReady Nepal
    </a>
    <div class="flex items-center gap-5 text-sm font-semibold text-slate-600">
      <a class="hover:text-indigo-700" href="index.php">Home</a>
      <a class="hover:text-indigo-700" href="demo.php">Demo</a>
      <a class="hover:text-indigo-700" href="mail.php">Mail</a>
      <a class="hover:text-indigo-700" href="test.php">Tests</a>
    </div>
  </div>
</nav>
<main>
