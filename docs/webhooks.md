# راهنمای وب‌هوک

در پنل بیت‌پل، دامنهٔ فروشگاه را تأیید و نشانی HTTPS مربوط به هر سرویس را ثبت کنید. نشانی وب‌هوک از لینک checkout جداست. سرویس‌های مجاز در ابزار PHP برابر `tether` و `card` هستند؛ تومان‌به‌تتر هم از `tether` استفاده می‌کند. کلید API برای استعلام و رمز وب‌هوک برای بررسی اصالت اعلان است؛ آن‌ها را جای هم استفاده نکنید.

نمونهٔ زیر داخل handler پذیرنده اجرا می‌شود. `$service` را از **مسیر داخلی ثابت** (مثلاً endpoint جدا برای تتر و کارت) تعیین کنید، نه از بدنهٔ ورودی. پیش از اجرا برای اندازهٔ بدنهٔ درخواست سقف بگذارید.

```php
use BitPal\Sdk\Webhook;

// یا در فریم‌ورک: بدنهٔ خام Request و X-Signature را از همان Request بخوانید.
$raw = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_SIGNATURE'] ?? null;
$secret = (string) getenv($service === 'card' ? 'BITPAL_CARD_WEBHOOK_SECRET' : 'BITPAL_TETHER_WEBHOOK_SECRET');

if (!is_string($raw) || !Webhook::verify($raw, $signature, $secret)) {
    http_response_code(401);
    return;
}

try {
    $notice = Webhook::notification($service, $raw, $signature, $secret);
} catch (JsonException | UnexpectedValueException) {
    http_response_code(400);
    return;
}
if ($notice === null) {
    http_response_code(204); // اعلان امضاشده‌ای که مربوط به تکمیل پرداخت نیست.
    return;
}
// notice شامل paymentId و orderId است؛ پس از تطبیق با سفارش خودتان استعلام بگیرید.
```

- **تتر یا تومان‌به‌تتر:** اعلان `status: "confirmed"` دارد. `payment_id` را با شناسهٔ ذخیره‌شدهٔ فاکتور تطبیق دهید و با `tetherStatus()` استعلام بگیرید.
- **کارت‌به‌کارت:** اعلان `event: "card_to_card.invoice.paid"` دارد. `invoiceId` را با شناسهٔ ذخیره‌شده تطبیق دهید و با `cardStatus()` استعلام بگیرید.

پیش از تکمیل سفارش، شناسهٔ پرداخت، مرجع سفارش، مبلغ نهایی ذخیره‌شده و وضعیت نهایی را با پاسخ استعلام تطبیق دهید. در تتر ارز و شبکه نیز باید یکی باشند. در کارت‌به‌کارت مبلغ نهاییِ قابل پرداخت را مقایسه کنید، نه مبلغ درخواستی. تأیید امضا به‌تنهایی مجوز تحویل کالا یا ثبت مالی نیست.

در تراکنش دیتابیس برنامهٔ خود، ثبت را با کلید یکتا برای ترکیب سرویس و شناسهٔ پرداخت انجام دهید. `X-Webhook-ID` برای پیگیری تلاش‌های تحویل مفید است اما نباید تنها کنترل تکرار باشد. فقط پس از ذخیرهٔ موفق یا تشخیص رویداد قبلاً پردازش‌شده پاسخ `2xx` بدهید. در خطای موقت استعلام یا ذخیره، سفارش را تمام‌شده فرض نکنید. SDK دیتابیس یا دفتر مالی را خودکار تغییر نمی‌دهد.

[نمونهٔ بدنه و پاسخ هر دو مسیر](https://github.com/bitpalprogateway-lab/bitpal-sdk/blob/main/docs/api-examples.md) · [وب‌هوک ساختگی بدون پرداخت](https://github.com/bitpalprogateway-lab/bitpal-sdk/tree/main/sandbox)
