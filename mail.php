<?php
require_once __DIR__ . '/common/config.php';
$pageTitle = 'Mail';
require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-7xl mx-auto px-4 py-8 grid lg:grid-cols-[260px_1fr] gap-5">
  <aside class="bg-white border rounded-xl p-4 h-fit">
    <button class="w-full bg-indigo-600 text-white rounded-lg py-3 font-bold mb-4"><i class="fa-solid fa-pen mr-1"></i> Compose</button>
    <div class="space-y-1 text-sm font-semibold">
      <div class="px-3 py-2 bg-indigo-50 text-indigo-700 rounded-lg"><i class="fa-solid fa-inbox w-5"></i> Inbox</div>
      <div class="px-3 py-2 text-slate-600"><i class="fa-solid fa-paper-plane w-5"></i> Sent</div>
      <div class="px-3 py-2 text-slate-600"><i class="fa-solid fa-flask w-5"></i> UA Tests</div>
    </div>
  </aside>

  <section class="bg-white border rounded-xl overflow-hidden">
    <div class="border-b p-5 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold">UAReady Mail Clone</h1>
        <p class="text-sm text-slate-500">Validate and send SMTPUTF8-ready email addresses.</p>
      </div>
      <span class="ua-badge bg-indigo-100 text-indigo-700">Mailtrap API</span>
    </div>
    <div class="p-5 space-y-4">
      <input id="to" data-ua="email" type="text" value="sachin.it.ktm.np@gmail.com" class="w-full border rounded-lg px-4 py-3" placeholder="To">
      <input id="subject" type="text" value="You are awesome!" class="w-full border rounded-lg px-4 py-3" placeholder="Subject">
      <textarea id="message" rows="9" class="w-full border rounded-lg px-4 py-3">Namaste,

Congrats for sending test email with Mailtrap!

UA test address supported by validation: mailbox6@क्यान.संगठन</textarea>
      <div class="flex flex-wrap gap-2">
        <button type="button" onclick="document.getElementById('to').value='sachin.it.ktm.np@gmail.com'; updatePanel();" class="text-xs bg-green-100 text-green-700 px-3 py-1.5 rounded-lg font-bold">Mailtrap working test</button>
        <button type="button" onclick="document.getElementById('to').value='mailbox6@क्यान.संगठन'; updatePanel();" class="text-xs bg-indigo-100 text-indigo-700 px-3 py-1.5 rounded-lg font-bold">UA mailbox test</button>
      </div>
      <details class="border rounded-lg p-4 bg-slate-50">
        <summary class="font-bold cursor-pointer">Sending settings</summary>
        <div class="mt-4 mb-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
          For Mailtrap real delivery to <strong>mailbox6@क्यान.संगठन</strong>, use a verified Mailtrap sending domain as From email. Mailtrap demo domains only send to the account owner.
        </div>
        <div class="grid md:grid-cols-2 gap-3 mb-4">
          <input id="mailtrapFrom" type="text" class="border rounded-lg px-3 py-2" value="hello@demomailtrap.co" placeholder="Mailtrap From email">
          <input id="mailtrapName" type="text" class="border rounded-lg px-3 py-2" value="Mailtrap Test" placeholder="Mailtrap From name">
        </div>
        <div class="text-xs font-bold text-slate-500 uppercase mb-2">Optional SMTP fallback</div>
        <div class="grid md:grid-cols-2 gap-3 mt-4">
          <input id="smtpHost" type="text" class="border rounded-lg px-3 py-2" placeholder="SMTP host, e.g. smtp.gmail.com">
          <input id="smtpPort" type="number" class="border rounded-lg px-3 py-2" value="587" placeholder="Port">
          <input id="smtpUser" type="text" class="border rounded-lg px-3 py-2" placeholder="SMTP username">
          <input id="smtpPass" type="password" class="border rounded-lg px-3 py-2" placeholder="SMTP password / app password">
          <input id="smtpFrom" type="text" class="border rounded-lg px-3 py-2" placeholder="From email, e.g. you@gmail.com">
          <input id="smtpName" type="text" class="border rounded-lg px-3 py-2" value="UAReady Nepal" placeholder="From name">
        </div>
        <label class="mt-3 flex items-center gap-2 text-sm">
          <input id="smtpTls" type="checkbox" checked>
          Use STARTTLS
        </label>
        <p class="text-xs text-slate-500 mt-2">Optional. Leave blank to send through the configured Mailtrap API token.</p>
      </details>
      <div class="grid lg:grid-cols-2 gap-4">
        <div id="uaPanel" class="bg-slate-50 rounded-lg p-4 text-sm"></div>
        <div id="sendResult" class="bg-slate-50 rounded-lg p-4 text-sm">Send status will appear here.</div>
      </div>
      <button onclick="sendMail()" class="bg-indigo-600 text-white font-bold rounded-lg px-5 py-3"><i class="fa-solid fa-paper-plane mr-1"></i> Send Test Email</button>
    </div>
  </section>
</div>

<script src="sdk/ua-ready.js"></script>
<script>
function updatePanel() {
  const result = UAReady.validateEmail(document.getElementById('to').value);
  document.getElementById('uaPanel').innerHTML = `
    <div class="font-bold ${result.valid ? 'text-green-700' : 'text-red-700'}">${result.message}</div>
    ${result.domain ? `<div class="mt-2">Domain: <code>${result.domain}</code></div>` : ''}
    ${result.punycode ? `<div>Punycode: <code>${result.punycode}</code></div>` : ''}
  `;
}
async function sendMail() {
  updatePanel();
  const res = await fetch('api/send-email.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      to: document.getElementById('to').value,
      subject: document.getElementById('subject').value,
      message: document.getElementById('message').value,
      smtp: {
        host: document.getElementById('smtpHost').value,
        port: document.getElementById('smtpPort').value,
        username: document.getElementById('smtpUser').value,
        password: document.getElementById('smtpPass').value,
        from_email: document.getElementById('smtpFrom').value,
        from_name: document.getElementById('smtpName').value,
        use_tls: document.getElementById('smtpTls').checked
      },
      mailtrap: {
        from_email: document.getElementById('mailtrapFrom').value,
        from_name: document.getElementById('mailtrapName').value
      }
    })
  });
  document.getElementById('sendResult').textContent = JSON.stringify(await res.json(), null, 2);
}
document.getElementById('to').addEventListener('input', updatePanel);
updatePanel();
</script>

<?php require_once __DIR__ . '/common/footer.php'; ?>
