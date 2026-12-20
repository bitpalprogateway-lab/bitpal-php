<div dir="rtl">

# درگاه پرداخت ارز دیجیتال و کارت‌به‌کارت بیت‌پل

![BitPal PHP SDK: پرداخت تتر، کارت‌به‌کارت و تومان‌به‌تتر](assets/bitpal-php-banner.svg)

ساخت و پیگیری فاکتور تتر، کارت‌به‌کارت و تومان‌به‌تتر در بک‌اند PHP.

[مستندات بیت‌پل](https://bitpal.pro/docs) · [روش‌های پرداخت](https://bitpal.pro/how-it-works) · [هاب چندزبانهٔ SDK](https://github.com/bitpalprogateway-lab/bitpal-sdk) · [پکیج در Packagist](https://packagist.org/packages/bitpalprogateway-lab/bitpal-php)

## نصب و پیش‌نیازها

PHP 8.1 یا بالاتر، Composer 2 و افزونه‌های PHP `curl` و `json`. برای هسته به فریم‌ورک نیازی نیست. دستور نصب نسخهٔ اول:

</div>

```bash
composer require bitpalprogateway-lab/bitpal-php:^1.0
```

<div dir="rtl">

کلید پذیرنده را در تنظیمات سمت سرور و رمز وب‌هوک هر سرویس را جداگانه ذخیره کنید. از قرار دادن آن‌ها در مرورگر، مخزن یا گزارش‌های برنامه خودداری کنید.

| مسیر | ساخت فاکتور | استعلام |
| --- | --- | --- |
| تتر مستقیم | `createTether()` | `tetherStatus()` |
| تومان‌به‌تتر | `createTetherFromToman()` | `tetherStatus()` |
| کارت‌به‌کارت یا شبای فعال | `createCardInvoice()` | `cardStatus()` |

[نمونهٔ هر پنج عملیات و خطاها](docs/payments.md) · [دریافت و بررسی وب‌هوک](docs/webhooks.md) · [Laravel، Symfony، Yii2 و PSR-18](docs/frameworks.md)

## جریان پرداخت

۱. از سفارش ذخیره‌شده فاکتور بسازید و شناسهٔ بیت‌پل و مبلغ قابل پرداخت را کنار سفارش نگه دارید.
۲. لینک پرداخت را به مشتری بدهید. پاسخ موفقِ ساخت یعنی فاکتور صادر شده، نه اینکه مشتری پرداخت کرده باشد.
۳. اعلان امضاشده را بررسی کنید، وضعیت را مستقیم از API بگیرید و فقط بعد از تطبیق کامل سفارش را یک‌بار ثبت کنید.

![جریان پرداخت کارت‌به‌کارت بیت‌پل](assets/card-flow.svg)

[نمودار تتر مستقیم](assets/tether-flow.svg) · [نمودار تومان‌به‌تتر](assets/toman-flow.svg) · [نمونهٔ درخواست و پاسخ و اعلان‌ها](https://github.com/bitpalprogateway-lab/bitpal-sdk/blob/main/docs/api-examples.md)

برای تمرین بدون انتقال پول، از [شبیه‌ساز مرورگری](https://bitpal.pro/payment-simulator.html) و [شبیه‌ساز محلی](https://github.com/bitpalprogateway-lab/bitpal-sdk/tree/main/sandbox) استفاده کنید. کلاینت پیش‌فرض به API زنده وصل می‌شود؛ تست‌های این بسته با پاسخ‌های ساختگی و بدون جابه‌جایی پول اجرا می‌شوند.

</div>

```bash
composer install
composer test
```
