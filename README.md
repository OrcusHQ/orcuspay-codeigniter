# Orcuspay CodeIgniter

## CodeIgniter 4

Install with Composer:

```bash
composer require orcushq/orcuspay-codeigniter
```

```php
use OrcusPay\CodeIgniter\Libraries\Orcuspay;

$orcuspay = new Orcuspay([
    'access_key' => getenv('ORCUSPAY_ACCESS_KEY'),
    'secret_key' => getenv('ORCUSPAY_SECRET_KEY'),
]);

$session = $orcuspay->create_checkout_session([
    'customer' => ['name' => 'Test', 'email' => 'test@example.com', 'phone' => '01700000000'],
    'success_url' => site_url('payment/success'),
    'cancel_url' => site_url('payment/cancel'),
    'line_items' => [[
        'quantity' => 1,
        'price_data' => [
            'unit_amount' => 10000,
            'product_data' => ['name' => 'Demo product'],
        ],
    ]],
]);
```

## CodeIgniter 3

Copy `application/libraries/Orcuspay.php`, install `orcushq/orcuspay-php`, then:

```php
$this->load->library('orcuspay');
$session = $this->orcuspay->create_checkout_session($payload);
redirect($session['url']);
```
