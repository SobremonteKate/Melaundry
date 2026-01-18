document.addEventListener('DOMContentLoaded', function () {
  const soapVar = document.getElementById('soapVar');
  const soapUsage = document.getElementById('soapUsage');
  const loadInput = document.getElementById('load'); // this replaces weight_kg
  const servicesAvail = document.getElementById('servicesAvail');

  function calculateAmount() {
    const soapVariant = soapVar.value;
    const usage = parseInt(soapUsage.value) || 0;
    const load = parseInt(loadInput.value) || 0;
    const service = servicesAvail.value;

    if (load <= 0) {
      document.getElementById('amount').value = "0.00";
      return;
    }

    let basePrice = 0, soapPrice = 0;

    switch (service) {
      case 'Wash and Dry with Fold': basePrice = 200; break;
      case 'Wash and Dry': basePrice = 180; break;
      case 'Wash and Dry with Customer-provided Detergent': basePrice = 140; break;
      case 'Dry Only': basePrice = 100; break;
      case 'Wash Only with Customer-provided Detergent': basePrice = 70; break;
    }

    switch (soapVariant) {
      case 'Detergent Powder and fabcon': soapPrice = 24; break;
      case 'Detergent Powder only': soapPrice = 16; break;
      case 'Fabcon only': soapPrice = 8; break;
      case 'Self Provided': soapPrice = 0; break;
    }

    const total = (basePrice * load) + (soapPrice * usage);
    document.getElementById('amount').value = total.toFixed(2);
  }

  // Add listeners
  soapVar.addEventListener('change', calculateAmount);
  soapUsage.addEventListener('input', calculateAmount);
  loadInput.addEventListener('input', calculateAmount); // now listening to load
  servicesAvail.addEventListener('change', calculateAmount);
});
