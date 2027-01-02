# Iraqi Dinar Exchange Rate API

Live **parallel market** exchange rates of the US dollar in Iraqi dinars (USD/IQD), **city by city**, as JSON: Baghdad, Erbil, Basra, Sulaymaniyah and 16 more places in Iraq. Buy and sell, with price history.

By [Pasha Dollar](https://pashadollar.com) · **[Documentation and plans](https://pashadollar.com/en/developers)** · [العربية](https://pashadollar.com/developers) · [OpenAPI 3.1](openapi.json)

## Quick start

```bash
curl -H "X-API-Key: YOUR_KEY" "https://pashadollar.com/v1/rates?city=baghdad"
```

Example answer (sample numbers, not a current rate):

```json
{
  "city": "baghdad",
  "buy": 166600,
  "sell": 166650,
  "unit": "100 USD",
  "updated_at": "2026-12-02T18:51:00+03:00",
  "source": "pashadollar.com"
}
```

Rates are in Iraqi dinars per 100 US dollars. Times are Baghdad time. No forward prices.

## Endpoints

| Request | Result |
|---|---|
| `GET /v1/rates` | All places in your plan |
| `GET /v1/rates?city=erbil` | One place |
| `GET /v1/history?city=basra&from=2026-12-01&to=2026-12-02` | Price history (Basic and Pro, up to 31 days per request) |
| `GET /v1/usage` | Your plan and the requests left today |

Places: `baghdad` `erbil` `sulaymaniyah` `basra` `najaf` `karbala` `tuz` `kirkuk` `duhok` `mosul` `babil` `diyala` `anbar` `salahuddin` `wasit` `qadisiyah` `muthanna` `dhiqar` `maysan` `halabja`

Send the key in the `X-API-Key` header, never in the URL. Errors: `401` invalid key, `403` outside your plan, `404` unknown place, `429` limit reached.

## Plans

| Plan | Price | Places | Rates | Requests a day | History |
|---|---|---|---|---|---|
| Trial | Free for life | Baghdad, Erbil, Sulaymaniyah and Basra | Delayed 15 minutes | 50 | — |
| Starter | 5,000 IQD / month (≈ $3) | All 20 | Delayed 15 minutes | 100 | — |
| Basic | 25,000 IQD / month (≈ $15) | All 20 | Live | 5,000 | 7 days |
| Pro | 75,000 IQD / month (≈ $45) | All 20 | Live, with instant notice to your server | 50,000 | Up to a year |
| Business | By agreement | All 20 | Live | Custom | Custom |

## Get a key

WhatsApp [+964 774 567 2481](https://wa.me/9647745672481) or api@pashadollar.com

## Examples

[Python](examples/rates.py) · [JavaScript (Node)](examples/rates.mjs) · [PHP](examples/rates.php)

Keep the key on your server; do not put it in a web page or a mobile app.

No coding? Put a [free dollar price box](https://pashadollar.com/widget.html) on your website with one line and no key.

## سعر الدولار في العراق — API

أسعار صرف الدولار مقابل الدينار العراقي في السوق الموازي لكل المحافظات، بيعاً وشراءً، بصيغة JSON. تجربة مجانية، والاشتراك من 5,000 دينار شهرياً. [التفاصيل بالعربية](https://pashadollar.com/developers)

---

The example code is free to use. The rates are subject to the [terms](https://pashadollar.com/en/developers): show “Rates from Pasha Dollar” on the free trial, and do not resell them. Rates are for information and may differ slightly between exchange shops.
