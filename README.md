# TravelPro — نظام عروض أسعار الفنادق

نظام متكامل لإدارة أسعار الفنادق وإنشاء عروض أسعار احترافية لشركات السياحة والسفر.

---

## المميزات

- **قاعدة بيانات فنادق** — 50+ فندق في 8 وجهات سياحية
- **3 موردين** — Alpha Star Travel / Brema Travel / Sun & Fun
- **4 سلاسل فندقية** — SunRise Hotels / Pickalbatros / Stella / Shams
- **عروض أسعار** — إنشاء عروض مع الغرف والإضافات والأطفال
- **4 أنواع ربح** — نسبة / مبلغ ثابت / مبلغ/فرد/ليلة / مبلغ/غرفة/ليلة
- **PDF احترافي** — الربح مدمج في سعر الغرفة بدون سطر منفصل
- **استيراد Google Sheets** — مع مطابقة AI للأسماء
- **واجهة عربية حديثة** — RTL كامل

---

## التثبيت

```bash
git clone https://github.com/omarhamdy010/travel.git
cd travel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

افتح: `http://localhost:8000`

---

## المتغيرات البيئية

```env
DB_CONNECTION=sqlite
ANTHROPIC_API_KEY=sk-ant-...   # لمطابقة أسماء الفنادق (اختياري)
```

---

## الصفحات

| الصفحة | الرابط |
|--------|--------|
| الفنادق | `/hotels/browse` |
| عرض جديد | `/quotes/create` |
| العروض | `/quotes` |
| الإدارة | `/hotels/manage` |
| الدليل | `/documentation` |

---

## التقنيات

Laravel 13 · PHP 8.3 · SQLite · mPDF · Bootstrap 5 · Anthropic Claude API
