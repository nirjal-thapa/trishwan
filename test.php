<?php
require_once __DIR__ . '/common/validation.php';
$pageTitle = 'Tests';
require_once __DIR__ . '/common/header.php';
$tests = json_decode(file_get_contents(__DIR__ . '/tests/ua-test-cases.json'), true) ?: [];
?>
<div class="max-w-6xl mx-auto px-4 py-10">
  <h1 class="text-4xl font-bold mb-6">UA Test Suite</h1>
  <div class="bg-white border rounded-xl overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-slate-100"><tr><th class="p-3 text-left">Value</th><th class="p-3">Expected</th><th class="p-3">Actual</th><th class="p-3 text-left">Message</th></tr></thead>
      <tbody>
      <?php foreach ($tests as $test):
        $result = $test['type'] === 'domain' ? validateDomain($test['value']) : validateEmail($test['value']);
        $pass = $result['valid'] === $test['expect'];
      ?>
        <tr class="border-t <?= $pass ? 'bg-green-50' : 'bg-red-50' ?>">
          <td class="p-3 font-mono"><?= e($test['value']) ?></td>
          <td class="p-3 text-center"><?= $test['expect'] ? 'valid' : 'invalid' ?></td>
          <td class="p-3 text-center font-bold"><?= $pass ? 'PASS' : 'FAIL' ?></td>
          <td class="p-3"><?= e($result['message']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/common/footer.php'; ?>
