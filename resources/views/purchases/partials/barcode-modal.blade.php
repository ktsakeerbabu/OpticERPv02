{{-- Barcode Printing Modal Partial --}}
<div id="purchase-barcode-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;backdrop-filter:blur(3px);">
    <div style="background:var(--surface);border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);width:100%;max-width:600px;max-height:85vh;display:flex;flex-direction:column;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
            <div style="font-family:var(--font-display);font-size:18px;font-weight:700;">🔖 Print Purchase Barcodes</div>
            <button type="button" onclick="closePurchaseBarcodeModal()" style="font-size:24px;color:var(--text-3);background:none;border:none;cursor:pointer;">&times;</button>
        </div>
        <div style="padding:20px;flex:1;overflow-y:auto;">
            <div class="field" style="margin-bottom:20px;">
                <label>Select Label Style</label>
                <select id="p-label-style" class="select2" style="width:100%;">
                    {{-- Options filled by JS --}}
                </select>
            </div>
            <div class="table-wrap">
                <table class="erp-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th style="width:80px;">Qty</th>
                            <th style="width:100px;text-align:right;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="p-items-body">
                        {{-- Rows filled by JS --}}
                    </tbody>
                </table>
            </div>
        </div>
        <div style="padding:16px 20px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:10px;">
            <button type="button" onclick="printAllPurchaseBarcodes()" class="btn btn-primary">🖨 Print All Items</button>
            <button type="button" onclick="closePurchaseBarcodeModal()" class="btn btn-ghost">Close</button>
        </div>
    </div>
</div>

<script>
    let currentPurchaseItems = [];

    function openPurchaseBarcodeModal(purchaseId) {
        const modal = document.getElementById('purchase-barcode-modal');
        const itemsBody = document.getElementById('p-items-body');
        const labelSelect = document.getElementById('p-label-style');
        
        itemsBody.innerHTML = '<tr><td colspan="3" style="text-align:center;padding:20px;">Loading items...</td></tr>';
        modal.style.display = 'flex';

        fetch(`/purchases/${purchaseId}/items`)
            .then(res => res.json())
            .then(data => {
                currentPurchaseItems = data.items;
                // Fill Label Styles
                labelSelect.innerHTML = data.labels.map(l => 
                    `<option value="${l.id}">${l.name} (${l.width_mm}x${l.height_mm}mm)</option>`
                ).join('') || '<option value="">No label styles found</option>';

                // Fill Items
                itemsBody.innerHTML = data.items.map((item, index) => `
                    <tr>
                        <td>
                            <div style="font-weight:600;">${item.product ? item.product.name : 'Unknown Product'}</div>
                            <div style="font-size:11px;color:var(--text-3);">${item.product ? item.product.sku : ''}</div>
                        </td>
                        <td>
                            <input type="number" class="erp-input p-qty-input" value="${item.quantity}" style="width:70px;padding:4px;" data-index="${index}">
                        </td>
                        <td style="text-align:right;">
                            <button type="button" class="btn btn-primary btn-xs" onclick="printItemBarcodeByIndex(${index})">Print</button>
                        </td>
                    </tr>
                `).join('');
                
                if(typeof $ !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
                    $('#p-label-style').select2({ dropdownParent: $('#purchase-barcode-modal') });
                }
            })
            .catch(err => {
                console.error(err);
                itemsBody.innerHTML = '<tr><td colspan="3" style="text-align:center;padding:20px;color:var(--c-red);">Error loading items.</td></tr>';
            });
    }

    function closePurchaseBarcodeModal() {
        document.getElementById('purchase-barcode-modal').style.display = 'none';
    }

    function printItemBarcodeByIndex(index) {
        const item = currentPurchaseItems[index];
        const qtyInput = document.querySelector(`.p-qty-input[data-index="${index}"]`);
        const qty = parseInt(qtyInput.value) || 0;
        if (qty <= 0) return alert('Please enter a valid quantity');
        
        printItemBarcode(item.product_id, qty);
    }

    function printItemBarcode(productId, quantity) {
        const labelId = document.getElementById('p-label-style').value;
        if (!labelId) return alert('Please select a label style first');

        fetch(`/barcode/print/${labelId}?product_id=${productId}`)
            .then(res => res.text())
            .then(zpl => {
                let fullZpl = '';
                for(let i=0; i<quantity; i++) fullZpl += zpl + "\n";
                
                const printWindow = window.open('', '_blank');
                printWindow.document.write('<html><head><title>ZPL Print</title></head><body><pre>' + fullZpl + '</pre></body></html>');
                printWindow.document.close();
            });
    }

    async function printAllPurchaseBarcodes() {
        const labelId = document.getElementById('p-label-style').value;
        if (!labelId) return alert('Please select a label style first');
        
        const qtyInputs = document.querySelectorAll('.p-qty-input');
        let fullZpl = '';
        
        for (let input of qtyInputs) {
            const index = input.dataset.index;
            const item = currentPurchaseItems[index];
            const qty = parseInt(input.value) || 0;
            
            if (qty > 0) {
                const response = await fetch(`/barcode/print/${labelId}?product_id=${item.product_id}`);
                const zpl = await response.text();
                for(let i=0; i<qty; i++) fullZpl += zpl + "\n";
            }
        }
        
        if (!fullZpl) return alert('No items to print');

        const printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>ZPL Print Bulk</title></head><body><pre>' + fullZpl + '</pre></body></html>');
        printWindow.document.close();
    }
</script>
