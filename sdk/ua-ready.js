(function (global) {
  'use strict';

  function normalize(value) {
    return typeof value.normalize === 'function' ? value.normalize('NFC') : value;
  }

  function isUnicode(value) {
    return /[^\x00-\x7F]/.test(value);
  }

  function detectScript(value) {
    if (/[\u0900-\u097F]/u.test(value)) return 'Devanagari';
    if (/[\u0600-\u06FF\u0750-\u077F]/u.test(value)) return 'Arabic';
    if (/[\u4E00-\u9FFF\u3400-\u4DBF]/u.test(value)) return 'Chinese';
    if (/[\u0400-\u04FF]/u.test(value)) return 'Cyrillic';
    if (/[A-Za-z]/.test(value)) return 'Latin';
    return 'Unknown';
  }

  const Punycode = {
    encodeLabel(label) {
      if (/^[\x00-\x7F]*$/.test(label)) return label;
      try {
        return new URL('http://' + label + '.test').hostname.split('.')[0];
      } catch (_) {
        return label;
      }
    },
    encodeDomain(domain) {
      return domain.split('.').map(label => this.encodeLabel(label)).join('.');
    }
  };

  function validateDomain(input) {
    if (!input || typeof input !== 'string') return { valid: false, message: 'Domain is required.' };
    let domain = normalize(input.trim()).toLowerCase();
    if (domain.includes('@')) {
      const count = (domain.match(/@/g) || []).length;
      if (count !== 1) return { valid: false, message: 'Domain can contain at most one @ when pasted from an email address.' };
      domain = domain.slice(domain.indexOf('@') + 1);
    }
    if (!domain) return { valid: false, message: 'Domain part after @ cannot be empty.' };
    if (/\s/u.test(domain)) return { valid: false, message: 'Domain cannot contain spaces.' };
    if (domain.includes('..')) return { valid: false, message: 'Domain cannot contain consecutive dots.' };
    if (domain.startsWith('.') || domain.endsWith('.')) return { valid: false, message: 'Domain cannot start or end with a dot.' };
    if (!domain.includes('.')) return { valid: false, message: 'Domain must contain at least one dot.' };

    for (const label of domain.split('.')) {
      if (!label) return { valid: false, message: 'Domain has an empty label.' };
      if (label.startsWith('-') || label.endsWith('-')) return { valid: false, message: `Label "${label}" cannot start or end with a hyphen.` };
      if (!/^[\p{L}\p{M}\p{N}-]+$/u.test(label)) return { valid: false, message: `Label "${label}" contains invalid characters.` };
    }

    const unicode = isUnicode(domain);
    const script = detectScript(domain);
    const punycode = Punycode.encodeDomain(domain);
    return {
      valid: true,
      unicode,
      script,
      domain,
      punycode,
      message: unicode ? `Valid IDN domain (${script}) -> ${punycode}` : 'Valid domain name'
    };
  }

  function validateEmail(input) {
    if (!input || typeof input !== 'string') return { valid: false, message: 'Email is required.' };
    const email = normalize(input.trim());
    if (/\s/u.test(email)) return { valid: false, message: 'Email cannot contain spaces.' };
    if ((email.match(/@/g) || []).length !== 1) return { valid: false, message: 'Email must contain exactly one @ symbol.' };
    const [local, domain] = email.split('@');
    if (!local) return { valid: false, message: 'Local part (before @) cannot be empty.' };
    if (!domain) return { valid: false, message: 'Domain part (after @) cannot be empty.' };
    if (local.startsWith('.') || local.endsWith('.')) return { valid: false, message: 'Local part cannot start or end with a dot.' };
    if (local.includes('..')) return { valid: false, message: 'Local part cannot contain consecutive dots.' };
    const domainResult = validateDomain(domain);
    if (!domainResult.valid) return { valid: false, message: 'Domain: ' + domainResult.message };
    const unicode = isUnicode(email);
    const script = detectScript(email);
    return {
      valid: true,
      unicode,
      script,
      local,
      domain: domainResult.domain,
      punycode: domainResult.punycode,
      message: unicode ? `Valid UA-ready email (${script} script)` : 'Valid email address'
    };
  }

  function setMessage(input, result) {
    let msg = input.nextElementSibling;
    if (!msg || !msg.classList.contains('ua-msg')) {
      msg = document.createElement('div');
      msg.className = 'ua-msg';
      input.insertAdjacentElement('afterend', msg);
    }
    input.classList.remove('border-red-400', 'border-green-500');
    input.classList.add(result.valid ? 'border-green-500' : 'border-red-400');
    msg.className = 'ua-msg ' + (result.valid ? 'ua-valid' : 'ua-invalid');
    msg.textContent = result.message;
  }

  function scanForms() {
    document.querySelectorAll('[data-ua]').forEach(input => {
      input.addEventListener('input', () => {
        const type = input.dataset.ua;
        const value = input.value.trim();
        if (!value) return;
        setMessage(input, type === 'domain' ? validateDomain(value) : validateEmail(value));
      });
    });
  }

  global.UAReady = {
    validateEmail,
    validateDomain,
    detectScript,
    isUnicode,
    toPunycode: domain => Punycode.encodeDomain(normalize(domain.trim())),
    scanForms
  };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', scanForms);
  else scanForms();
})(window);
