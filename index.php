<?php
require_once __DIR__ . '/common/config.php';
$pageTitle = 'Home';
require_once __DIR__ . '/common/header.php';
?>

<section class="bg-gradient-to-br from-indigo-700 via-blue-700 to-cyan-700 text-white">
  <div class="max-w-7xl mx-auto px-4 py-20 grid lg:grid-cols-2 gap-10 items-center">
    <div>
      <p class="font-bold uppercase tracking-widest text-cyan-200 text-sm mb-4">UA Adaptation Hackathon Nepal 2026</p>
      <h1 class="text-5xl font-bold leading-tight mb-5">UAReady Email and Domain Validation System</h1>
      <p class="text-lg text-blue-100 mb-8">Validate SMTPUTF8/EAI email addresses and IDN domains across Devanagari, Latin, Arabic, Chinese, and more.</p>
      <div class="flex flex-wrap gap-3">
        <a href="demo.php" class="bg-white text-indigo-700 font-bold px-6 py-3 rounded-lg">Live Demo</a>
        <a href="mail.php" class="bg-indigo-950/40 border border-white/30 text-white font-bold px-6 py-3 rounded-lg">Mail Clone</a>
      </div>
    </div>
    <div class="bg-white/10 border border-white/20 rounded-2xl p-6 backdrop-blur">
      <div class="space-y-4 text-sm">
        <div class="bg-white text-slate-900 rounded-lg p-4">mailbox6@क्यान.संगठन <span class="text-green-600 font-bold">valid</span></div>
        <div class="bg-white text-slate-900 rounded-lg p-4">राम@नेपाल.नेपाल <span class="text-green-600 font-bold">valid</span></div>
        <div class="bg-white text-slate-900 rounded-lg p-4">नेपाल!.नेपाल <span class="text-red-600 font-bold">invalid</span></div>
      </div>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-14 grid md:grid-cols-4 gap-4">
  <?php foreach (['SMTPUTF8', 'EAI', 'IDNA/UTS46', 'NFC Normalization'] as $item): ?>
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
      <i class="fa-solid fa-circle-check text-green-600 mb-3"></i>
      <h2 class="font-bold"><?= e($item) ?></h2>
    </div>
  <?php endforeach; ?>
</section>

<?php require_once __DIR__ . '/common/footer.php'; ?>
