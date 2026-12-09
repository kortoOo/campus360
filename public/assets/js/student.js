(() => {
  'use strict';
  const box = document.getElementById('qrBox');
  if (!box) return;

  // The QR holds the School ID. The gate scanner reads the same value.
  if (typeof QRCode === 'undefined') {
    box.textContent = 'QR code could not load. Show your School ID at the gate.';
    return;
  }
  new QRCode(box, {
    text: box.dataset.qr,
    width: 220,
    height: 220,
    colorDark: '#34070D',
    colorLight: '#ffffff',
    correctLevel: QRCode.CorrectLevel.M,
  });
})();
