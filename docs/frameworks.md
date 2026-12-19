# راه‌اندازی BitPal در Laravel، Yii2 و Symfony

ابتدا [SDK و روش نصب Composer](../README.md) را ببینید. پیش از ساخت پرداخت، مالکیت سفارش را از کاربر احرازشده بررسی کنید؛ مبلغ و شناسه را از سفارش خودتان بگیرید، نه از درخواست مرورگر.

## Laravel

آداپتور Laravel از HTTP Client خود فریم‌ورک (`Illuminate\Http\Client\Factory`) استفاده می‌کند.

کلید را در بخش `bitpal` در فایل `config/services.php` با `['key' => env('BITPAL_API_KEY')]` تعریف کنید. در `register()` سرویس‌پراوایدر برنامه:

```php
$this->app->singleton(\BitPal\Sdk\Client::class, function ($app) {
    return new \BitPal\Sdk\Client(
        (string) config('services.bitpal.key'),
        new \BitPal\Framework\LaravelTransport($app->make(\Illuminate\Http\Client\Factory::class)),
    );
});
```

برای آزمون برنامه می‌توانید از [Http::fake](https://laravel.com/docs/http-client#testing) و `Http::preventStrayRequests()` استفاده کنید. کلاس SDK را در سرویس پرداخت تزریق کنید. مثال:

```php
$result = $bitpal->createTetherFromToman([
    'order_id' => $orderReference,
    'amount_toman' => $validatedOrderToman,
    'network' => 'BEP20',
]);
```

## Yii2

در پروژهٔ Yii2، `composer require yiisoft/yii2-httpclient` را هم اجرا کنید. در bootstrap برنامهٔ خود، پس از بارگذاری Yii:

```php
Yii::$container->setSingleton(\BitPal\Sdk\Client::class, static function () {
    return new \BitPal\Sdk\Client(
        (string) getenv('BITPAL_API_KEY'),
        new \BitPal\Framework\YiiTransport(),
    );
});
```

SDK را در سرویس سفارش تزریق کنید. برای صدور کارت‌به‌کارت:

```php
$result = $bitpal->createCardInvoice([
    'orderId' => $orderReference,
    'deviceId' => $trustedMerchantDeviceId,
    'amountToman' => $validatedOrderToman,
]);
```

هر دو مثال فاکتور می‌سازند، نه پرداخت موفق. پاسخ را با سفارش ذخیره کنید و پس از دریافت اعلان، [امضا و وضعیت را تطبیق دهید](webhooks.md). این فایل‌ها مسیر HTTP عمومی یا تکمیل خودکار سفارش ایجاد نمی‌کنند.

[مرجع گزینه‌های HTTP Client در Yii2](https://www.yiiframework.com/extension/yiisoft/yii2-httpclient/doc/guide/2.0/en/usage-request-options)

## Symfony و سایر فریم‌ورک‌های Composer

کلاینت PHP بدون فریم‌ورک کار می‌کند. برای جایگزینی HTTP پیش‌فرض با Symfony یا هر کلاینت سازگار با PSR-18، یک پیاده‌سازی PSR-18 و کارخانهٔ PSR-17 تزریق کنید. مثال Symfony:

```bash
composer require symfony/http-client nyholm/psr7 psr/http-client
```

```php
use BitPal\Sdk\Client;
use BitPal\Sdk\PsrTransport;
use Nyholm\Psr7\Factory\Psr17Factory;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\Psr18Client;

$factory = new Psr17Factory();
$http = HttpClient::create([
    'max_redirects' => 0,
    'timeout' => 5,
    'max_duration' => 15,
]);
$psr = new Psr18Client($http, $factory, $factory);
$bitpal = new Client(
    (string) getenv('BITPAL_API_KEY'),
    new PsrTransport($psr, $factory, $factory),
);
```

در پروژهٔ واقعی این نمونه را در DI ثبت کنید. برای کلاینت‌های دیگر هم redirect و retry خودکار را غیرفعال کنید تا کلید به مقصد دیگر نرود و فاکتور ناخواسته تکرار نشود. در Symfony برای وب‌هوک از `$request->getContent()`، و در Laravel از `$request->getContent()` استفاده کنید؛ JSON بازسازی‌شده برای بررسی امضا معتبر نیست.
