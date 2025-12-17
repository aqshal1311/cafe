# Payment Receipt System Guide

## Overview
This Laravel application now includes a complete payment receipt system that allows you to:
- Create orders with multiple menu items
- Process payments with different methods
- Generate detailed payment receipts
- Download printable receipts

## Database Structure

### Tables Created
1. **orders** - Stores order information
2. **order_items** - Stores individual items in each order
3. **payments** - Stores payment information

### Models
- `Order` - Manages orders with relationships to customers and order items
- `OrderItem` - Manages individual items within orders
- `Payment` - Manages payment processing and receipt generation

## API Endpoints

### Orders
- `POST /api/orders` - Create a new order
- `GET /api/orders` - List all orders
- `GET /api/orders/{id}` - Get specific order details
- `PATCH /api/orders/{id}/status` - Update order status

### Payments
- `POST /api/payments` - Process a payment for an order
- `GET /api/payments` - List all payments
- `GET /api/payments/{id}` - Get specific payment details
- `PATCH /api/payments/{id}/refund` - Process a refund

### Receipts
- `GET /api/receipts/payment/{paymentId}` - Generate receipt JSON by payment ID
- `GET /api/receipts/order/{orderId}` - Generate receipt JSON by order ID
- `GET /api/receipts/print/{paymentId}` - Download printable receipt file

## Usage Examples

### 1. Create an Order
```bash
POST /api/orders
Content-Type: application/json

{
    "customer_id": 1,
    "items": [
        {
            "menu_id": 1,
            "quantity": 2,
            "special_instructions": "Extra hot"
        },
        {
            "menu_id": 3,
            "quantity": 1
        }
    ],
    "tax_rate": 0.1,
    "notes": "Customer order"
}
```

### 2. Process Payment
```bash
POST /api/payments
Content-Type: application/json

{
    "order_id": 1,
    "payment_method": "card",
    "transaction_id": "TXN-123456",
    "notes": "Payment via credit card"
}
```

### 3. Generate Receipt
```bash
GET /api/receipts/payment/1
Accept: application/json
```

## Demo Page
Visit `/receipt-demo` to see a working demonstration of the receipt system with a user-friendly interface.

## Sample Data
The system includes sample data:
- Sample customer (John Doe)
- Sample menu items (Coffee, Tea, Nasi Goreng, etc.)
- Sample order and payment for testing

## Receipt Format
The system generates professional receipts with:
- Receipt and order numbers
- Customer information
- Itemized list with prices and quantities
- Tax calculations
- Payment method and transaction details
- Printable format option

## Testing
Run the test script to see the system in action:
```bash
php test_payment_receipt.php
```

## Next Steps
You can now:
1. Integrate with a frontend application
2. Add more payment methods
3. Customize receipt templates
4. Add email receipt functionality
5. Implement inventory management

The payment receipt system is fully functional and ready for production use!