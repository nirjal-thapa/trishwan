<?php
require_once __DIR__ . '/common/config.php';
$pageTitle = 'Demo';
require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-5xl mx-auto px-4 py-10">
  <div class="text-center mb-8">
    <h1 class="text-4xl font-bold">UA Validation Demo</h1>
    <p class="text-slate-500 mt-2">Try internationalised email and domain validation in real time.</p>
  </div>

  <div class="grid lg:grid-cols-2 gap-6">
    <form id="demoForm" class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm space-y-5">
      <div>
        <label class="font-bold block mb-2">Email Address</label>
        <input id="email" type="text" data-ua="email" value="mailbox6@क्यान.संगठन" class="w-full border rounded-lg px-4 py-3">
      </div>
      <div>
        <label class="font-bold block mb-2">Domain</label>
        <input id="domain" type="text" data-ua="domain" value="क्यान.संगठन" class="w-full border rounded-lg px-4 py-3">
      </div>
      <button type="button" onclick="runBackend()" class="bg-indigo-600 text-white font-bold px-5 py-3 rounded-lg">Validate Backend</button>
    </form>

    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
      <h2 class="font-bold mb-3">Backend Result</h2>
      <pre id="result" class="bg-slate-950 text-green-300 rounded-lg p-4 overflow-auto text-sm">Waiting...</pre>
    </div>
  </div>
</div>

<script src="sdk/ua-ready.js"></script>
<script>
async function runBackend() {
  const value = document.getElementById('email').value;
  const res = await fetch('api/validate.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ type: 'email', value })
  });
  document.getElementById('result').textContent = JSON.stringify(await res.json(), null, 2);
}
runBackend();
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
