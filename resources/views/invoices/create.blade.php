@extends("layouts.app")

@section("title", "Create Invoice")

@section("content")
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Create Invoice</h3>
        
        <form action="{{ route("invoices.store") }}" method="POST" id="invoiceForm">
            @csrf
            
            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Patient</label>
                    <select name="patient_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">Select Patient</option>
                        @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Due Date</label>
                    <input type="date" name="due_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Invoice Items</label>
                <div id="invoiceItems" class="mt-2 space-y-3">
                    <div class="flex space-x-3 items-start">
                        <select name="items[0][treatment_id]" required class="flex-1 rounded-md border-gray-300 shadow-sm">
                            <option value="">Select Treatment</option>
                            @foreach($treatments as $treatment)
                            <option value="{{ $treatment->id }}" data-cost="{{ $treatment->cost }}">{{ $treatment->name }} - ${{ $treatment->cost }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="items[0][quantity]" value="1" min="1" required class="w-20 rounded-md border-gray-300 shadow-sm">
                        <input type="number" name="items[0][unit_price]" step="0.01" min="0" required class="w-32 rounded-md border-gray-300 shadow-sm" placeholder="Unit Price">
                        <button type="button" onclick="removeItem(this)" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <button type="button" onclick="addItem()" class="mt-2 bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                    <i class="fas fa-plus mr-1"></i>Add Item
                </button>
            </div>
            
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tax Rate (%)</label>
                    <input type="number" name="tax_rate" value="0" step="0.01" min="0" max="100" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Discount Amount</label>
                    <input type="number" name="discount_amount" value="0" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div class="bg-gray-50 p-3 rounded">
                    <p class="text-sm font-medium text-gray-700">Subtotal: $<span id="subTotal">0.00</span></p>
                    <p class="text-sm font-medium text-gray-700">Total: $<span id="totalAmount">0.00</span></p>
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route("invoices.index") }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create Invoice</button>
            </div>
        </form>
    </div>
</div>

<script>
let itemCount = 1;

function addItem() {
    const itemsDiv = document.getElementById("invoiceItems");
    const newItem = document.createElement("div");
    newItem.className = "flex space-x-3 items-start";
    newItem.innerHTML = `
        <select name="items[${itemCount}][treatment_id]" required class="flex-1 rounded-md border-gray-300 shadow-sm">
            <option value="">Select Treatment</option>
            @foreach($treatments as $treatment)
            <option value="{{ $treatment->id }}" data-cost="{{ $treatment->cost }}">{{ $treatment->name }} - ${{ $treatment->cost }}</option>
            @endforeach
        </select>
        <input type="number" name="items[${itemCount}][quantity]" value="1" min="1" required class="w-20 rounded-md border-gray-300 shadow-sm">
        <input type="number" name="items[${itemCount}][unit_price]" step="0.01" min="0" required class="w-32 rounded-md border-gray-300 shadow-sm" placeholder="Unit Price">
        <button type="button" onclick="removeItem(this)" class="text-red-600 hover:text-red-800">
            <i class="fas fa-trash"></i>
        </button>
    `;
    itemsDiv.appendChild(newItem);
    itemCount++;
    
    // Add event listeners to new inputs
    const inputs = newItem.querySelectorAll("select, input");
    inputs.forEach(input => {
        input.addEventListener("change", calculateTotals);
        input.addEventListener("input", calculateTotals);
    });
}

function removeItem(button) {
    if (document.getElementById("invoiceItems").children.length > 1) {
        button.parentElement.remove();
        calculateTotals();
    }
}

function calculateTotals() {
    let subTotal = 0;
    
    document.querySelectorAll("#invoiceItems > div").forEach(function(itemDiv, index) {
    const quantity = itemDiv.querySelector('input[name="items[' + index + '][quantity]"]').value || 0;
    const unitPrice = itemDiv.querySelector('input[name="items[' + index + '][unit_price]"]').value || 0;
    subTotal += quantity * unitPrice;
});
    
    const taxRate = document.querySelector('input[name="tax_rate"]').value || 0;
const discount = document.querySelector('input[name="discount_amount"]').value || 0;
    
    const taxAmount = subTotal * (taxRate / 100);
    const total = subTotal + taxAmount - discount;
    
    document.getElementById("subTotal").textContent = subTotal.toFixed(2);
    document.getElementById("totalAmount").textContent = total.toFixed(2);
}

// Initialize event listeners
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll("select, input").forEach(input => {
        input.addEventListener("change", calculateTotals);
        input.addEventListener("input", calculateTotals);
    });
    calculateTotals();
});
</script>
@endsection