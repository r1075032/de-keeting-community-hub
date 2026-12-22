/* Maakt een betaalcode volgens de Europese standaard (EPC069-12), voor bank-apps. */
(function () {
  'use strict';
  const root = document.querySelector('[data-gift]');
  if (!root) return;
  const own = root.querySelector('#own');
  const help = root.querySelector('#own-help');

  function parse(text) {
    if (!/^\d{1,5}([.,]\d{1,2})?$/.test(text.trim())) return null;
    const amount = Number(text.trim().replace(',', '.'));
    return amount > 0 && amount <= 10000 ? amount : null;
  }

  function draw() {
    const choice = root.querySelector('[name="amount"]:checked').value;
    const isOwn = choice === 'own';
    const amount = parse(isOwn ? own.value : choice);
    root.querySelector('[data-own]').hidden = !isOwn;
    root.querySelector('[data-code]').hidden = !amount;
    root.querySelector('[data-check]').hidden = !amount;
    help.textContent = isOwn && own.value && !amount
      ? 'Vul een bedrag in tussen €0,01 en €10.000, bijvoorbeeld 12,50.' : 'Bijvoorbeeld 12,50.';
    if (!amount) {
      root.querySelector('[data-text]').textContent = 'Vul eerst een bedrag in.';
      return;
    }
    const text = amount.toLocaleString('nl-BE', { minimumFractionDigits: amount % 1 ? 2 : 0, maximumFractionDigits: 2 });
    const code = window.qrcode(0, 'M');
    code.addData(['BCD', '002', '1', 'SCT', '', 'De Keeting vzw', 'BE86001256125950', 'EUR' + amount.toFixed(2), '', '', 'Gift'].join('\n'));
    code.make();
    root.querySelector('[data-code]').innerHTML = code.createSvgTag({ scalable: true, margin: 0, title: 'Betaalcode voor een gift van €' + text });
    root.querySelector('[data-text]').textContent = 'Gift van €' + text;
  }

  root.addEventListener('input', draw);
  root.addEventListener('change', draw);
  draw();
})();
