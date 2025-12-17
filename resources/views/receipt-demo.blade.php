<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .receipt {
            border: 2px dashed #333;
            padding: 20px;
            margin: 20px 0;
            background: #fff;
            font-family: 'Courier New', monospace;
            white-space: pre-line;
        }
        .btn {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }
        .btn:hover {
            background: #0056b3;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧾 Payment Receipt System Demo</h1>
        
        <div class="success">✅ System Status: Ready</div>
        
        <h2>Available Actions</h2>
        
        <button class="btn" onclick="generateReceipt(1)">Generate Receipt for Payment #1</button>
        <button class="btn" onclick="generateReceiptByOrder(1)">Generate Receipt for Order #1</button>
        <button class="btn" onclick="downloadReceipt(1)">Download Printable Receipt</button>
        
        <div id="receipt-container">
            <h3>Receipt Preview</h3>
            <div class="receipt" id="receipt-display">
                Click a button above to generate a receipt...
            </div>
        </div>

        <h2>API Endpoints</h2>
        <ul>
            <li><strong>GET</strong> /api/receipts/payment/{paymentId} - Generate receipt by payment ID</li>
            <li><strong>GET</strong> /api/receipts/order/{orderId} - Generate receipt by order ID</li>
            <li><strong>GET</strong> /api/receipts/print/{paymentId} - Download printable receipt</li>
        </ul>

        <h2>Sample Order Flow</h2>
        <ol>
            <li>Customer places order via <code>POST /api/orders</code></li>
            <li>Payment is processed via <code>POST /api/payments</code></li>
            <li>Receipt is generated via <code>GET /api/receipts/payment/{id}</code></li>
        </ol>
    </div>

    <script>
        async function generateReceipt(paymentId) {
            try {
                const response = await fetch(`/api/receipts/payment/${paymentId}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    displayReceipt(data.receipt);
                } else {
                    document.getElementById('receipt-display').textContent = 'Error: ' + data.message;
                }
            } catch (error) {
                document.getElementById('receipt-display').textContent = 'Error: ' + error.message;
            }
        }

        async function generateReceiptByOrder(orderId) {
            try {
                const response = await fetch(`/api/receipts/order/${orderId}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    displayReceipt(data.receipt);
                } else {
                    document.getElementById('receipt-display').textContent = 'Error: ' + data.message;
                }
            } catch (error) {
                document.getElementById('receipt-display').textContent = 'Error: ' + error.message;
            }
        }

        function downloadReceipt(paymentId) {
            window.open(`/api/receipts/print/${paymentId}`, '_blank');
        }

        function displayReceipt(receipt) {
            let receiptText = `=====================================
           PAYMENT RECEIPT           
=====================================

Receipt #: ${receipt.receipt_info.payment_number}
Order #: ${receipt.receipt_info.order_number}
Date: ${receipt.receipt_info.date}
Cashier: ${receipt.receipt_info.cashier}

Customer: ${receipt.customer_info.name}
Email: ${receipt.customer_info.email}

=====================================
ITEMS ORDERED
=====================================
`;

            receipt.items.forEach(item => {
                receiptText += `${item.name}\n`;
                receiptText += `  ${item.quantity} x $${item.price} = $${item.subtotal}\n`;
                if (item.special_instructions) {
                    receiptText += `  Note: ${item.special_instructions}\n`;
                }
                receiptText += `\n`;
            });

            receiptText += `=====================================
Subtotal:        $${receipt.totals.subtotal}
Tax:             $${receipt.totals.tax_amount}
-------------------------------------
TOTAL:           $${receipt.totals.total_amount}
=====================================

Payment Method: ${receipt.payment_info.method}
Amount Paid: $${receipt.payment_info.amount_paid}`;

            if (receipt.payment_info.transaction_id) {
                receiptText += `\nTransaction ID: ${receipt.payment_info.transaction_id}`;
            }

            receiptText += `\nStatus: ${receipt.payment_info.status}

`;

            if (receipt.notes) {
                receiptText += `Notes: ${receipt.notes}\n\n`;
            }

            receiptText += `=====================================
     Thank you for your business!    
=====================================`;

            document.getElementById('receipt-display').textContent = receiptText;
        }
    </script>
</body>
</html>