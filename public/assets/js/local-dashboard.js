const billForm = document.getElementById('bill-compute-form');
const clientNameInput = document.getElementById('client-name');
const clientAddressInput = document.getElementById('client-address');
const meterNumberInput = document.getElementById('meter-number');
const billingMonthInput = document.getElementById('billing-month');
const unitsConsumedInput = document.getElementById('meter-reading');
const ratePerUnitInput = document.getElementById('rate-per-unit');
const totalAmountDisplayInput = document.getElementById('total-amount-display');

function hasAnyFormInput() {
	return clientNameInput.value.trim() !== ''
		|| clientAddressInput.value.trim() !== ''
		|| meterNumberInput.value.trim() !== ''
		|| billingMonthInput.value !== ''
		|| unitsConsumedInput.value !== '';
}

function resolveTierRate(unitsConsumed) {
	if (unitsConsumed > 500) {
		return 15;
	}

	if (unitsConsumed > 200) {
		return 13;
	}

	return unitsConsumed > 0 ? 10 : 0;
}

function calculateTieredEnergyCharge(unitsConsumed) {
	const firstTierUnits = Math.min(unitsConsumed, 200);
	const secondTierUnits = Math.min(Math.max(unitsConsumed - 200, 0), 300);
	const thirdTierUnits = Math.max(unitsConsumed - 500, 0);

	return (firstTierUnits * 10) + (secondTierUnits * 13) + (thirdTierUnits * 15);
}

function syncPreview() {
	const clientName = clientNameInput.value.trim() || 'No client selected';
	const clientAddress = clientAddressInput.value.trim() || 'No address provided';
	const meterNumber = meterNumberInput.value.trim() || 'No meter number provided';
	const billingMonth = billingMonthInput.value || 'Waiting for input.';
	const unitsConsumed = Number(unitsConsumedInput.value || 0);
	const tierRate = resolveTierRate(unitsConsumed);
	const energyCharge = calculateTieredEnergyCharge(unitsConsumed);
	const totalAmount = energyCharge;

	ratePerUnitInput.value = tierRate > 0 ? tierRate.toFixed(2) : '';
	totalAmountDisplayInput.value = unitsConsumed > 0 ? totalAmount.toFixed(2) : '';
	document.getElementById('result-client').textContent = clientName;
	document.getElementById('result-address').textContent = clientAddress;
	document.getElementById('result-meter').textContent = meterNumber;
	document.getElementById('result-energy').textContent = '₱' + energyCharge.toFixed(2);
	document.getElementById('result-service').textContent = '₱0.00';
	document.getElementById('result-total').textContent = '₱' + totalAmount.toFixed(2);
	document.getElementById('result-period').textContent = billingMonth;
}

clientNameInput.addEventListener('input', syncPreview);
clientAddressInput.addEventListener('input', syncPreview);
meterNumberInput.addEventListener('input', syncPreview);
billingMonthInput.addEventListener('input', syncPreview);
unitsConsumedInput.addEventListener('input', syncPreview);

billForm.addEventListener('reset', function () {
	ratePerUnitInput.value = '';
	totalAmountDisplayInput.value = '';
	document.getElementById('result-client').textContent = 'No client selected';
	document.getElementById('result-address').textContent = 'No address provided';
	document.getElementById('result-meter').textContent = 'No meter number provided';
	document.getElementById('result-energy').textContent = '₱0.00';
	document.getElementById('result-service').textContent = '₱0.00';
	document.getElementById('result-total').textContent = '₱0.00';
	document.getElementById('result-period').textContent = 'Waiting for input.';
});

if (hasAnyFormInput()) {
	syncPreview();
}
