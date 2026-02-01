# Order & Payment Management API

A RESTful API built with Laravel 12 for managing orders and processing payments with multiple payment gateways.

## Features

- **Authentication**: Token-based authentication using Laravel Sanctum
- **Order Management**: Full CRUD operations for orders with items
- **Payment Processing**: Support for multiple payment gateways (Credit Card, PayPal, Bank Transfer)
- **Extensible Architecture**: Easy to add new payment gateways using Strategy Pattern
- **Clean Code**: Follows SOLID principles with Action Pattern for business logic

## Tech Stack

- PHP 8.4
- Laravel 12
- Laravel Sanctum (API Authentication)
- MySQL/SQLite
- Pest (Testing Framework)

## Installation

### 1. Clone the repository

```bash
git clone git@github.com:BNhashem16/Tocaan.git
cd Tocaan
```

### 2. Install dependencies

```bash
composer install
```

### 3. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure database

Update `.env` with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tocaan_task
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Start the server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## API Endpoints

### Authentication

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/v1/auth/register` | Register a new user |
| POST | `/api/v1/auth/login` | Login and get token |
| POST | `/api/v1/auth/logout` | Logout (requires auth) |
| GET | `/api/v1/auth/me` | Get current user info |

### Orders

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/v1/orders` | List user's orders |
| POST | `/api/v1/orders` | Create a new order |
| GET | `/api/v1/orders/{id}` | Get order details |
| PUT | `/api/v1/orders/{id}` | Update an order |
| DELETE | `/api/v1/orders/{id}` | Delete an order |

### Payments

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/v1/payments` | List user's payments |
| GET | `/api/v1/orders/{id}/payments` | List payments for an order |
| POST | `/api/v1/orders/{id}/payments` | Process payment for an order |
| GET | `/api/v1/payments/{id}` | Get payment details |

## API Usage Examples

### Register

```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

**Response:**
```json
{
  "message": "User registered successfully.",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "token": "1|abc123..."
}
```

### Login

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Create Order

```bash
curl -X POST http://localhost:8000/api/v1/orders \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {your-token}" \
  -d '{
    "items": [
      {
        "product_name": "Product 1",
        "quantity": 2,
        "price": 29.99
      },
      {
        "product_name": "Product 2",
        "quantity": 1,
        "price": 49.99
      }
    ]
  }'
```

**Response:**
```json
{
  "message": "Order created successfully.",
  "order": {
    "id": 1,
    "status": "pending",
    "total": "109.97",
    "items": [...]
  }
}
```

### Update Order Status

```bash
curl -X PUT http://localhost:8000/api/v1/orders/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {your-token}" \
  -d '{
    "status": "confirmed"
  }'
```

### Process Payment

```bash
curl -X POST http://localhost:8000/api/v1/orders/1/payments \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {your-token}" \
  -d '{
    "payment_method": "credit_card"
  }'
```

**Available payment methods:** `credit_card`, `paypal`, `bank_transfer`

**Response:**
```json
{
  "message": "Payment processed successfully.",
  "payment": {
    "id": 1,
    "order_id": 1,
    "payment_method": "credit_card",
    "status": "successful",
    "amount": "109.97",
    "transaction_id": "CC_ABC123..."
  }
}
```

## Project Structure

```
app/
├── Actions/                    # Business logic (Action Pattern)
│   ├── Auth/
│   │   ├── LoginUserAction.php
│   │   ├── LogoutUserAction.php
│   │   └── RegisterUserAction.php
│   ├── Order/
│   │   ├── CreateOrderAction.php
│   │   ├── DeleteOrderAction.php
│   │   └── UpdateOrderAction.php
│   └── Payment/
│       └── ProcessPaymentAction.php
│
├── Data/                       # Data Transfer Objects (DTOs)
│   ├── CreateOrderData.php
│   ├── LoginUserData.php
│   ├── OrderItemData.php
│   ├── ProcessPaymentData.php
│   ├── RegisterUserData.php
│   └── UpdateOrderData.php
│
├── Enums/                      # Enumerations
│   ├── OrderStatus.php         # pending, confirmed, cancelled
│   ├── PaymentMethod.php       # credit_card, paypal, bank_transfer
│   └── PaymentStatus.php       # pending, successful, failed
│
├── Exceptions/                 # Custom Exceptions
│   ├── Handler/
│   │   └── ApiExceptionHandler.php
│   ├── BusinessException.php
│   ├── InvalidCredentialsException.php
│   ├── InvalidPaymentGatewayException.php
│   ├── OrderHasPaymentsException.php
│   └── ...
│
├── Services/
│   ├── Auth/
│   │   └── TokenService.php
│   └── PaymentGateways/        # Strategy Pattern
│       ├── Contracts/
│       │   └── PaymentGatewayInterface.php
│       ├── BankTransferGateway.php
│       ├── CreditCardGateway.php
│       ├── PayPalGateway.php
│       ├── PaymentGatewayFactory.php
│       └── PaymentResult.php
│
└── Policies/                   # Authorization
    ├── OrderPolicy.php
    └── PaymentPolicy.php
```

## Architecture

### Strategy Pattern (Payment Gateways)

The payment system uses the Strategy Pattern, making it easy to add new payment methods:

```
PaymentGatewayInterface
        │
        ├── CreditCardGateway
        ├── PayPalGateway
        └── BankTransferGateway
```

### Action Pattern

Business logic is encapsulated in Action classes:

- **Single Responsibility**: Each action handles one specific task
- **Testable**: Easy to unit test
- **Reusable**: Can be called from controllers, commands, or jobs

### Error Handling

All API errors return consistent JSON format:

```json
{
  "success": false,
  "message": "Error description",
  "error_code": "ERROR_CODE"
}
```

**Common Error Codes:**
| Code | Description |
|------|-------------|
| `VALIDATION_ERROR` | Invalid input data |
| `UNAUTHENTICATED` | Missing or invalid token |
| `UNAUTHORIZED` | No permission for this action |
| `RESOURCE_NOT_FOUND` | Resource does not exist |
| `ORDER_HAS_PAYMENTS` | Cannot delete order with payments |
| `INVALID_CREDENTIALS` | Wrong email or password |

## Adding a New Payment Gateway

### Step 1: Add Enum Case

```php
// app/Enums/PaymentMethod.php

enum PaymentMethod: string
{
    case CreditCard = 'credit_card';
    case PayPal = 'paypal';
    case BankTransfer = 'bank_transfer';
    case Stripe = 'stripe';  // Add this

    public function label(): string
    {
        return match ($this) {
            // ...
            self::Stripe => 'Stripe',
        };
    }
}
```

### Step 2: Create Gateway Class

```php
// app/Services/PaymentGateways/StripeGateway.php

namespace App\Services\PaymentGateways;

use App\Enums\PaymentMethod;
use App\Models\Payment;
use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;

class StripeGateway implements PaymentGatewayInterface
{
    public function process(Payment $payment): PaymentResult
    {
        // Call Stripe API here
        // Return PaymentResult::success() or PaymentResult::failure()
    }

    public function getName(): string
    {
        return $this->getPaymentMethod()->label();
    }

    public function getPaymentMethod(): PaymentMethod
    {
        return PaymentMethod::Stripe;
    }
}
```

### Step 3: Register in Factory

```php
// app/Services/PaymentGateways/PaymentGatewayFactory.php

protected static array $gateways = [
    PaymentMethod::CreditCard->value => CreditCardGateway::class,
    PaymentMethod::PayPal->value => PayPalGateway::class,
    PaymentMethod::BankTransfer->value => BankTransferGateway::class,
    PaymentMethod::Stripe->value => StripeGateway::class,  // Add this
];
```

That's it! The new payment method is now available.

## Running Tests

```bash
# Run all tests
php artisan test

# Run in compact mode
php artisan test --compact

# Run specific test file
php artisan test --filter=PaymentProcessingTest

# Run with coverage
php artisan test --coverage
```

**Current Test Coverage:** 55 tests, 183 assertions

## Business Rules

| Rule | Description |
|------|-------------|
| Payment for confirmed orders only | Payments are rejected for pending or cancelled orders |
| No deletion with payments | Orders with existing payments cannot be deleted |
| User data isolation | Users can only access their own orders and payments |
| Auto-calculated totals | Order total is automatically calculated from items |

## Code Quality

```bash
# Format code with Laravel Pint
vendor/bin/pint

# Check for issues without fixing
vendor/bin/pint --test
```

## Postman Collection

A Postman collection is available at `docs/postman_collection.json` for easy API testing.

To use:
1. Open Postman
2. Click "Import"
3. Select the `postman_collection.json` file
4. Set the `base_url` variable to your API URL
5. After login, set the `token` variable with the received token

## Database Schema

```
users
├── id
├── name
├── email
├── password
└── timestamps

orders
├── id
├── user_id (FK)
├── status (enum: pending, confirmed, cancelled)
├── total (decimal)
└── timestamps

order_items
├── id
├── order_id (FK)
├── product_name
├── quantity
├── price (decimal)
└── timestamps

payments
├── id
├── order_id (FK)
├── payment_method (enum)
├── status (enum: pending, successful, failed)
├── transaction_id
├── amount (decimal)
├── gateway_response (json)
└── timestamps
```

## License

MIT License
