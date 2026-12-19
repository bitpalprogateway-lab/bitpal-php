# ساخت و استعلام فاکتور

سه قطعهٔ زیر **سه گزینهٔ مستقل** هستند؛ برای یک سفارش فقط روش انتخاب‌شده توسط مشتری را اجرا کنید. قبل از صدور، مالکیت سفارش را بررسی کنید و مبلغ و شناسه را از دیتابیس خودتان بخوانید، نه از ورودی مرورگر. مقادیر زیر آموزشی‌اند؛ اجرای کد با کلید واقعی به API زنده درخواست می‌فرستد.

```php
require 'vendor/autoload.php';

use BitPal\Sdk\Client;

$bitpal = new Client((string) getenv('BITPAL_API_KEY'));
```

## تتر مستقیم

![تتر مستقیم](../assets/tether-flow.svg)

```php
$created = $bitpal->createTether([
    'order_id' => $orderReference,
    'amount' => $orderUsdt,
    'currency' => 'USDT',
    'network' => 'BEP20',
]);
// payment_id و payment_url پاسخ را کنار سفارش نگه دارید.
$status = $bitpal->tetherStatus($created['payment_id']);
```

## تبدیل تومان به تتر

![تبدیل تومان به تتر](../assets/toman-flow.svg)

```php
$created = $bitpal->createTetherFromToman([
    'order_id' => $orderReference,
    'amount_toman' => $orderToman,
    'network' => 'BEP20',
]);
// quote و مبلغ قطعی USDT را برای تطبیق بعدی نگه دارید.
$status = $bitpal->tetherStatus($created['payment_id']);
```

## کارت‌به‌کارت

![کارت‌به‌کارت](../assets/card-flow.svg)

```php
$created = $bitpal->createCardInvoice([
    'orderId' => $orderReference,
    'deviceId' => $pairedDeviceId,
    'amountToman' => $orderToman,
    'rail' => 'card',
]);
// id را ذخیره کنید؛ amountToman نهایی ممکن است با مبلغ درخواستی فرق کند.
$status = $bitpal->cardStatus($created['id']);
```

در کارت‌به‌کارت، برای هدایت مشتری فقط `checkoutPath` نسبیِ پاسخ را به مبدا ثابت `https://bitpal.pro` وصل کنید. برای تتر، قبل از هدایت مشتری از HTTPS و تطابق دقیق نام میزبان لینک پاسخ با `bitpal.pro` مطمئن شوید. کد SDK هیچ لینک برگشتی را خودکار دنبال نمی‌کند.

استعلام تتر در `data.status` مقدار `confirmed` و استعلام کارت‌به‌کارت مقدار `PAID` دارد. تطبیق مبلغ قطعیِ فاکتور، شناسه و سفارش همچنان لازم است. برای مبلغ USDT از مقایسهٔ اعشاری دقیق و نه float استفاده کنید.

در خطای شبکه یا timeout، کلاینت خودکار درخواست ایجاد را تکرار نمی‌کند؛ ممکن است سرویس درخواست اول را اعمال کرده باشد. وضعیت را از مسیر مستند API و رکوردهای محلی روشن کنید. خطای HTTP با کد آن گزارش می‌شود؛ [مرجع خطاها و payloadها](https://github.com/bitpalprogateway-lab/bitpal-sdk/blob/main/docs/api.md) را ببینید.

[تست آفلاین](../tests/offline.php) · [وب‌هوک و تطبیق سفارش](webhooks.md)
