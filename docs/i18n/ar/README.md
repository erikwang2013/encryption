# erikwang2013/encryption

> 官网 / Website: [https://package.erik.xyz/encryption/](https://package.erik.xyz/encryption/)

**Languages:** [English](../en/README.md) | [简体中文](../../../README.zh-CN.md) | [한국어](../ko/README.md) | [Русский](../ru/README.md) | [Deutsch](../de/README.md) | [Français](../fr/README.md) | [Español](../es/README.md) | [Português](../pt/README.md) | [हिन्दी](../hi/README.md) | **العربية** | [বাংলা](../bn/README.md) | [Bahasa Indonesia](../id/README.md) | [日本語](../ja/README.md)

<p align="center">
  <img src="../../mascot.svg" alt="Locky، تميمة المشروع: قفل يحمل مفتاحًا ذهبيًا" width="150" height="150">
</p>

مكتبة مكوّنات تشفير قابلة للتوصيل: توفّر في إطار عقد موحّد **التشفير المتماثل** و**التشفير غير المتماثل** و**التجزئة** و**اشتقاق المفاتيح** (HKDF / PBKDF2)، مع تطبيقات تشمل AES/Sodium والخوارزميات الوطنية الصينية SM2/SM3/SM4/ZUC. قابلة للتثبيت عبر Composer.

**Locky**، القفل الظاهر أعلاه، هو تميمة المشروع: يحتفظ بمفتاح واحد لكل خوارزمية، وبـ IV جديد في كل استدعاء، وبفتحة مفتاح لا تفشي سرًّا. ويمكن لتطبيقك أن يعرضه أيضًا — إذ يُعيد `Mascot::svg()` الرسم لاستخدامه في HTML، ويُعيد `Mascot::ascii()` شعارًا لسطر الأوامر، وقيمة `Mascot::NAME` هي `Locky`.

## عن المشروع

### ما هي

`erikwang2013/encryption` مكتبة مكوّنات تشفير مكتوبة بلغة PHP خالصة، تمنح تطبيقات PHP تشفيرًا وتجزئةً واشتقاق مفاتيح **آمنة من ناحية الأنواع وقابلة للتوسّع**. لا تعتمد على أي إطار عمل، وتعمل بمعزل عن غيرها أو داخل Laravel وThinkPHP وHyperf وwebman.

تجد أدناه [بنية المشروع](#بنية-المشروع) إلى جانب مخططات SVG لكلٍّ من [التصميم المعماري](#نظرة-عامة-على-البنية) و[التصميم الوظيفي](#التصميم-الوظيفي) و[دورة حياة الطلب](#دورة-حياة-الطلب)؛ وتقع ملفات المخططات المصدرية في [`docs/`](../../).

### لماذا وُجدت

مشهد التشفير في PHP مُشتّت: فـ Laravel يوفّر `Crypt` خاصًّا به، والخوارزميات الوطنية الصينية (SM2/SM3/SM4) تفتقر إلى حزمة Composer موحّدة، وأساسيات اشتقاق المفاتيح (HKDF/PBKDF2) لا تجد واجهة مشتركة. تجمع هذه المكتبة الخوارزميات السائدة — المتماثلة وغير المتماثلة والتجزئة واشتقاق المفاتيح — تحت **نظام عقود واحد**، بحيث:

- **لا يعتمد كود التطبيق إلا على الواجهات** — ويصبح تبديل الخوارزميات بلا أي تغيير في منطق الأعمال
- **تحصل الخوارزميات الوطنية (Guomi) على معاملة من الدرجة الأولى** — إذ تُستدعى عبر المدير نفسه المستخدم مع AES/Sodium
- **إدارة المفاتيح موحّدة المعايير** — إذ تُشتق مفاتيح فرعية لكل خوارزمية من مفتاح رئيسي واحد، ما يمنع إعادة استخدام المفتاح نفسه بين الشفرات المختلفة
- **الإعدادات الافتراضية آمنة** — إذ يأتي التشفير الموثّق (GCM / encrypt-then-MAC) وقيم IV العشوائية والمقارنة بزمن ثابت جاهزةً منذ البداية

### حالات الاستخدام

- التشفير على مستوى الحقول (تشفير البيانات الشخصية مثل أرقام الهواتف أو أرقام الهوية قبل تخزينها في قاعدة البيانات)
- التعايش بين خوارزميات متعددة والترحيل التدريجي (مثل الانتقال من AES-256-CBC إلى AES-256-GCM)
- الأنظمة الخلفية المتوافقة مع الخوارزميات الوطنية الصينية (SM2 غير متماثل، SM3 للتجزئة، SM4 متماثل، ZUC شيفرة تدفقية)
- توقيع واجهات API والتحقق منها (HMAC / SHA-256 / SM3)
- اشتقاق مفاتيح فرعية من كلمات المرور أو من المفاتيح الرئيسية (PBKDF2 / HKDF)

## جدول المحتويات

- [التوافق مع أطر العمل](#التوافق-مع-أطر-العمل)
- [التكامل مع كل إطار عمل](#التكامل-مع-كل-إطار-عمل)
- [البدء السريع](#البدء-السريع)
- [نظرة عامة على البنية](#نظرة-عامة-على-البنية)
- [التصميم الوظيفي](#التصميم-الوظيفي)
- [دورة حياة الطلب](#دورة-حياة-الطلب)
- [المتطلبات](#المتطلبات)
- [التثبيت](#التثبيت)
- [الخوارزميات والمعرّفات المدمجة](#الخوارزميات-والمعرّفات-المدمجة)
- [الاستخدام](#الاستخدام)
- [بنية المشروع](#بنية-المشروع)
- [الأسئلة الشائعة](#الأسئلة-الشائعة)
- [ملاحظات أمنية](#ملاحظات-أمنية)
- [تشغيل الاختبارات](#تشغيل-الاختبارات)
- [الترخيص](#الترخيص)

---

## التوافق مع أطر العمل

لا تعتمد هذه الحزمة على أي إطار عمل ويب. فهي تُوزَّع كمكتبة Composer لا تحوي إلا الأصناف والتحميل التلقائي. وفي تطبيقك نفّذ `composer require erikwang2013/encryption`؛ فالتوجيه وحاوية الحقن والإعدادات لا علاقة لها بالأمر.

تحتاج إلى **PHP ≥ 8.0** وإلى الإضافات والاعتماديات المذكورة في [المتطلبات](#المتطلبات). وبذلك تعمل إصدارات أطر العمل التالية (جنبًا إلى جنب مع واجهات التشفير الخاصة بكل إطار؛ مع حقن `EncryptionManager` وغيره حسب الحاجة): يشغّل CI مجموعة الاختبارات الكاملة على **PHP 8.0–8.6** (بما في ذلك 8.5 و8.6).

| إطار العمل | ملاحظات |
|-----------|--------|
| **Laravel** 7 / 8 / 9 / 10 / 11 | ثبّتها في بيئة تشغيل **PHP 8.0+**. الإصدار الوحيد الذي لا يستوفي قيد هذه الحزمة هو Laravel 7 العامل على PHP 7.x — فحدّث PHP أولًا. |
| **ThinkPHP** 6 / 8 | أضف الحزمة إلى `require` في ملف `composer.json` القياسي الخاص بالتطبيق. تم التحقق في تطبيق ThinkPHP 8 نظيف مع PHP 8.5/8.6 (`php think service:discover` برمز خروج 0). |
| **Hyperf** 2 / 3 | اطلبها في ملف `composer.json` الخاص بالخدمة؛ وسجّل singleton في `config` أو factory كما اعتدت في Hyperf. |
| **webman** 1 / 2 | نفّذ `composer require` في جذر المشروع؛ واستخدمها من أصناف الأعمال أو من مساعدات `support`. |

### التكامل مع كل إطار عمل

لا يوجد ServiceProvider مخصّص لـ Laravel ولا حزمة سلوك (behavior) مخصّصة لـ ThinkPHP. أنت تسجّل `EncryptionManager` (أو غيره من المدراء) في **حاوية الحقن (DI container)** أو في **factory للـ singleton** داخل إطار عملك، مع تحميل مفتاح رئيسي بطول 32 بايت من الإعدادات أو من متغيّرات البيئة. المقاطع التالية مختصرة إلى الحد الأدنى؛ **فاتبع سياستك الأمنية الخاصة** في التعامل مع المفاتيح (`.env`، KMS، خدمات الإعدادات) — ولا تضع الأسرار مباشرة في الكود.

**Laravel (في `App\Providers\AppServiceProvider` أو في ServiceProvider مخصّص)**

```php
use Erikwang2013\Encryption\EncryptionManagerFactory;

public function register(): void
{
    $this->app->singleton(\Erikwang2013\Encryption\EncryptionManager::class, function () {
        $raw = config('app.custom_master_key'); // e.g. base64 for 32 bytes
        $master = is_string($raw) ? base64_decode($raw, true) : '';
        if ($master === false || strlen($master) !== 32) {
            throw new \RuntimeException('Invalid 32-byte master key.');
        }
        return EncryptionManagerFactory::fromMasterKey($master, 'aes-256-gcm');
    });
}
```

استدعِها عبر `app(\Erikwang2013\Encryption\EncryptionManager::class)`. وهذا **لا** يحل محل `Crypt` / `encrypt()` في Laravel: فهدف هذه المكتبة هو التشفير على مستوى الحقول وسجلات الخوارزميات المتعددة، بينما تغطي مساعدات Laravel تسلسل بيانات الإطار وملفات تعريف الارتباط وما شابهها.

**ThinkPHP 6 / 8 (صنف خدمة أو factory في `common.php`)**

```php
use Erikwang2013\Encryption\EncryptionManagerFactory;

function app_encryption_manager(): \Erikwang2013\Encryption\EncryptionManager
{
    static $mgr = null;
    if ($mgr === null) {
        $raw = config('app.master_key');
        $master = is_string($raw) ? base64_decode($raw, true) : false;
        if ($master === false || strlen($master) !== 32) {
            throw new \RuntimeException('Invalid 32-byte master key.');
        }
        $mgr = EncryptionManagerFactory::fromMasterKey($master, 'aes-256-gcm');
    }
    return $mgr;
}
```

تم التحقق في تطبيق ThinkPHP 8 نظيف مع PHP 8.5/8.6: بعد `composer require` ينتهي `php think service:discover` برمز خروج 0 ويحلل `app_encryption_manager()` الصنف `EncryptionManager`. لا تسجّل هذه الحزمة أي دوال مساعدة عامة في التحميل التلقائي لـ Composer، لذا لا تتعارض مع مساعدات ThinkPHP مثل `app()` و`env()` و`config()` و`event()` و`base_path()`.

ويمكنك كذلك تعريف `EncryptionService` داخل `app\service` وحقنه في المتحكمات (controllers) لتسهيل المحاكاة في الاختبارات.

**Hyperf 2 / 3 (ملف `config/autoload/dependencies.php` أو factories بالتعليقات التوضيحية)**

```php
use Erikwang2013\Encryption\EncryptionManager;
use Erikwang2013\Encryption\EncryptionManagerFactory;

return [
    EncryptionManager::class => function () {
        $master = base64_decode((string) config('encryption.master_key'), true);
        return EncryptionManagerFactory::fromMasterKey($master, 'aes-256-gcm');
    },
];
```

في وضع الـ coroutine، إذا جاءت المفاتيح من إعدادات بعيدة، فخزّن القيمة المُحلَّلة في الذاكرة المؤقتة.

**webman 1 / 2**

سجّل `EncryptionManager` في حاوية `support` العامة داخل `config/plugin.php`، أو في `bootstrap` مخصّص، أو في `support/bootstrap.php` إن كنت تستخدم هذا النمط، أو أنشئها عبر `EncryptionManagerFactory::fromMasterKey(...)` داخل أصناف الخدمة. لا يفرض webman حاوية بعينها — **فاتبع اصطلاحات مشروعك**.

**Vanilla PHP (بدون إطار عمل)**

لا توجد حاوية يمكن التسجيل فيها: نفّذ `composer require` في جذر المشروع، ثم ابنِ المدير مرة واحدة وأعد استخدامه. وتوجد نسخة قابلة للتشغيل من هذا القسم في [`examples/plain-php/`](../../../examples/plain-php) — ويطبع `php examples/plain-php/demo.php` دورة كاملة: تشفير → تخزين → قراءة → فك تشفير → كشف التلاعب.

```php
// bootstrap.php — require this once from your front controller
use Erikwang2013\Encryption\EncryptionManagerFactory;

$raw = getenv('ENCRYPTION_MASTER_KEY');            // base64 of 32 random bytes
$key = is_string($raw) ? base64_decode($raw, true) : false;
if ($key === false || strlen($key) !== 32) {
    throw new RuntimeException('ENCRYPTION_MASTER_KEY must be base64 of 32 bytes.');
}
$manager = EncryptionManagerFactory::fromMasterKey($key, 'aes-256-gcm');

// anywhere else in the project
$stored = base64_encode($manager->encrypt($phone));   // store as TEXT
$phone  = $manager->decrypt(base64_decode($stored));  // read it back
```

```bash
# generate the key once, keep it in the server environment — never in the code
export ENCRYPTION_MASTER_KEY="$(php -r 'echo base64_encode(random_bytes(32)), PHP_EOL;')"
```

ملاحظات لمشاريع PHP المجرّدة: الجزء المكلف هو الـ factory (فهي تشتق كل المفاتيح الفرعية وتسجّل كل أداة تشفير)، لذا استدعها مرة واحدة لكل عملية (process) وأعد استخدام النسخة ذاتها بدل إنشائها مع كل استعلام؛ واحفظ المفتاح في بيئة العملية أو في مخزن أسرار خاص بك مع نسخة احتياطية — ففقدانه يعني فقدان البيانات؛ والتقط `EncryptionException` عند القراءة وسجّل الخطأ على الخادم بدلًا من إعادة السبب إلى العميل؛ والنص المشفَّر بيانات ثنائية، لذا خزّن `base64_encode(...)` في عمود `TEXT` أو البايتات الخام في عمود `BLOB`.

### مسائل لا تتعلق بهذه المكتبة

- ترقيات إطار العمل (مثل الانتقال من Laravel 10 إلى 11) **لا** تتطلب عادةً أي تغيير في واجهات هذه المكتبة. وإذا أبلغ Composer عن تعارض في إصدار PHP، فاتبع قيد `php` الخاص بهذه الحزمة في `composer.json`.
- تتطلب الخوارزمية الوطنية الصينية **SM2** الإضافة **`ext-gmp`**؛ وبدونها تفشل الأصناف المعنية في وقت التشغيل بصرف النظر عن إطار العمل.

---

## البدء السريع

1. في جذر مشروعك: `composer require erikwang2013/encryption:^2.0` (أو قيد الإصدار الذي نشرته).
2. تأكد من أن `php -v` تُظهر **8.0+** وأن `openssl` مفعّلة؛ ولاستخدام `sodium-xchacha20` أو SM2، ثبّت الإضافتين `sodium` و/أو `gmp` حسب الحاجة.
3. استخدم `use Erikwang2013\Encryption\...` واختر `EncryptionManager` أو التجزئة أو اشتقاق المفاتيح وغيرها كما هو موضّح في [الاستخدام](#الاستخدام).

---

## نظرة عامة على البنية

تُقسَّم الإمكانات إلى أربع عائلات من العقود، لكلٍّ منها سجلها الخاص وواجهة اختيارية (`*Manager`) لأغراض التركيب والاختبار. وتتخذ كل عائلة الشكل نفسه — واجهة العقد → السجل → الواجهة → التطبيقات — بينما تربط `EncryptionManagerFactory` العائلة المتماثلة انطلاقًا من مفتاح رئيسي واحد.

![التصميم المعماري: كود التطبيق يستدعي الواجهة، والواجهة تحلّ التطبيق عبر السجل، وكل تطبيق يحقّق عقدًا؛ والمصنع يشتق مفاتيح فرعية لكل خوارزمية](./architecture-design.svg)

المصدر: [`docs/architecture-design.svg`](./architecture-design.svg)

| الإمكانية | العقد | السجل | الواجهة (الخوارزمية الافتراضية) |
|------------|----------|----------|----------------------------|
| التشفير المتماثل | `SymmetricCipherInterface` (الاسم البديل `EncryptorInterface`) | `EncryptorRegistry` | `EncryptionManager` |
| التشفير غير المتماثل | `AsymmetricCipherInterface` | `AsymmetricCipherRegistry` | `AsymmetricCryptoManager` |
| التجزئة | `HasherInterface` | `HasherRegistry` | `HashingManager` |
| اشتقاق المفاتيح (IKM) | `KeyDerivationInterface` | `KeyDerivationRegistry` | `KeyDerivationManager` |
| الاشتقاق من كلمات المرور | `PasswordBasedKdfInterface` | `PasswordBasedKdfRegistry` | `PasswordBasedKdfManager` |

ملاحظات التصميم:

- **التشفير المتماثل**: تربط كل نسخة مفتاحًا ثابتًا؛ والحمولات ثنائية — وهو مناسب لتشفير الحقول بالجملة.
- **التشفير غير المتماثل**: يمرّر كل استدعاء مادة المفتاح العام/الخاص (الصيغة يحدّدها التطبيق، مثل ترميز SM2 الست عشري).
- **التجزئة**: بصمات أحادية الاتجاه دون مفتاح سري (أو تجزئة قياسية على طريقة SM3).
- **اشتقاق المفاتيح**: توسّع **HKDF** مادة مفاتيح عالية العشوائية إلى مفاتيح فرعية؛ و**PBKDF2** يمدّ كلمات المرور البشرية (استخدم ملحًا عشوائيًا وعدد تكرارات مرتفعًا).

---

## التصميم الوظيفي

ست عائلات من الإمكانات، تأتي كل عائلة بالمعرّفات المذكورة أدناه. وإضافة خوارزمية جديدة تقتصر على صنف جديد واستدعاء واحد لـ `register()` — فلا يتغيّر شيء في النواة، ويظل كود التطبيق معتمدًا على الواجهات وحدها.

![التصميم الوظيفي: التشفير المتماثل، والتشفير غير المتماثل، والتجزئة، واشتقاق المفاتيح، والاشتقاق من كلمات المرور، والخوارزميات الوطنية الصينية، مع مبادئ التصميم والإعدادات الآمنة الافتراضية ومسار التوسّع](./functional-design.svg)

المصدر: [`docs/functional-design.svg`](./functional-design.svg)

| العائلة | المعرّف | الغرض |
|--------|-----------|----------------|
| التشفير المتماثل | `aes-256-gcm`, `sodium-xchacha20`, `aes-256-cbc-hmac`, `sm4-cbc`, `zuc-128` | تشفير على مستوى الحقول لأي حجم، بمفتاح واحد مرتبط بكل نسخة |
| التشفير غير المتماثل | `sm2` | مادة المفتاح العام/الخاص تُمرَّر مع كل استدعاء (ست عشري)، وتتطلب `ext-gmp` |
| التجزئة | `sha256`, `sm3` | بصمات أحادية الاتجاه للتوقيع وفحوص السلامة |
| اشتقاق المفاتيح (IKM) | `hkdf-sha256` | توسيع مادة مفاتيح عالية العشوائية إلى مفاتيح فرعية لكل غرض |
| الاشتقاق من كلمات المرور | `pbkdf2-sha256` | مدّ كلمات المرور البشرية (ملح عشوائي، 600 000 تكرار افتراضيًا) |
| Guomi (الخوارزميات الوطنية) | SM2 / SM3 / SM4 / ZUC | الخوارزميات الوطنية عبر العقود نفسها؛ أما SM1 / SM7 / SM9 فترفع `UnsupportedNationalAlgorithmException` |

---

## دورة حياة الطلب

تُنفَّذ التهيئة مرة واحدة لكل عملية (process)؛ أما التشفير وفك التشفير فهما المسار الساخن في كل طلب. وتحمل كل حمولة بادئة إصدار (`v2`)، فيبقى النص المشفَّر المكتوب اليوم قابلًا للقراءة بعد أي تدوير للمفاتيح.

![دورة حياة الطلب: توفير مفتاح رئيسي بطول 32 بايت، واشتقاق المفاتيح الفرعية، وتسجيل التطبيقات، والتشفير بـ IV عشوائي، وحفظ الحمولة ذات الإصدار، ثم الحل والتحقق وفك التشفير — إضافة إلى التدوير وأنماط الفشل](./lifecycle.svg)

المصدر: [`docs/lifecycle.svg`](./lifecycle.svg)

1. **التوفير** — مفتاح رئيسي بطول 32 بايت من `.env` أو من KMS؛ ويرفض المصنع أي طول آخر.
2. **الاشتقاق والتسجيل** — تشتق `EncryptionManagerFactory::fromMasterKey()` مفتاحًا فرعيًا واحدًا لكل خوارزمية باستخدام HMAC-SHA256 (بعنوان معلومات مميّز لكلٍّ منها)، وتسجّل كل المشفّرات دفعة واحدة.
3. **التشفير** — `$manager->encrypt($data, 'aes-256-gcm')`؛ ويُولَّد IV/nonce عشوائي في كل استدعاء، وتُحسب العلامة (tag) أو MAC على النص المشفَّر.
4. **الحفظ** — تُكتب الحمولة الثنائية `v2 | IV | tag/MAC | ciphertext` في عمود `BLOB`، أو تُرمَّز بـ `base64_encode` للتخزين النصي.
5. **فك التشفير** — يختار المعرّف المخزَّن التطبيق المناسب، وتُفحَص البادئة والطول، وتُقارَن العلامة/MAC بزمن ثابت، وعندها فقط يُعاد النص الأصلي. وأي فشل يرفع `EncryptionException`.

---

## المتطلبات

| البند | التفاصيل |
|------|---------|
| PHP | `^8.0` (عند الدمج مع أطر العمل المذكورة أعلاه، يسود هذا القيد؛ مُختبَر في CI على PHP 8.0–8.6) |
| الإضافة | `ext-openssl` (مطلوبة) |
| الإضافة | `ext-sodium` (اختيارية، من أجل `sodium-xchacha20`) |
| الإضافة | `ext-gmp` (اختيارية، لتشفير وفك تشفير **SM2** وتوليد المفاتيح) |
| Composer | `pohoc/crypto-sm` (اعتمادية؛ أغلفة SM2/SM3/SM4) |

يستخدم SM3 تطبيق `sm3` الأصلي في OpenSSL متى وفّره OpenSSL المرتبط (OpenSSL 1.1.1+)، وإلا فإنه يعود إلى تطبيق PHP الصرف في `pohoc/crypto-sm` — الناتج متطابق بايتًا ببايت، لكنه أبطأ بكثير (تربيعي في الذاكرة: ~490 MB و~85 s لبصمة واحدة بحجم 1 MiB، مقابل ~4 MB عند ~60 MB/s أصلًا). يتطلب SM4-CBC خوارزمية `sm4-cbc` في OpenSSL (OpenSSL 1.1.1+)؛ ولا يوجد مسار احتياطي بـ PHP الصرف.

## التثبيت

### من مسار محلي (للتطوير)

في ملف `composer.json` الخاص بالمشروع المستهلِك:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "/absolute/path/to/encryption"
        }
    ],
    "require": {
        "erikwang2013/encryption": "@dev"
    }
}
```

ثم:

```bash
composer update erikwang2013/encryption
```

### من Git / Packagist (بعد الإصدار)

```bash
composer require erikwang2013/encryption:^2.0
```

(ادفع المستودع إلى Git remote متاح وإلى مصدر Composer، أو انشره على Packagist.)

---

## الخوارزميات والمعرّفات المدمجة

### التشفير المتماثل (`SymmetricCipherInterface`)

| المعرّف (`getIdentifier`) | الصنف | طول المفتاح | ملاحظات |
|------------------------------|-------|------------|--------|
| `aes-256-gcm` | `Aes256GcmEncryptor` | 32 بايت | AEAD؛ الخيار الافتراضي الموصى به للأنظمة الجديدة |
| `sodium-xchacha20` | `SodiumXChaCha20Encryptor` | 32 بايت | تتطلب `ext-sodium` |
| `aes-256-cbc-hmac` | `OpenSslAes256CbcEncryptor` | 32 بايت | CBC + HMAC للتوافق مع الأنظمة القديمة |
| `sm4-cbc` | `Sm4CbcEncryptor` | 16 بايت | SM4-CBC (OpenSSL SM4) |
| `zuc-128` | `ZucEncryptor` | 16 بايت | شيفرة تدفقية ZUC-128 |

### التشفير غير المتماثل (`AsymmetricCipherInterface`)

| المعرّف | الصنف | ملاحظات |
|------------|-------|--------|
| `sm2` | `Sm2AsymmetricCipher` | SM2؛ المفاتيح والنص المشفَّر بترميز ست عشري؛ تتطلب `ext-gmp` |

يمكنك أيضًا استخدام الواجهة الثابتة `Sm2EncryptionService`؛ وسلوكها مطابق لـ `Sm2AsymmetricCipher`.

### التجزئة (`HasherInterface`)

| المعرّف | الصنف | طول الخرج |
|------------|-------|-----------------|
| `sha256` | `Sha256Hasher` | 32 بايت |
| `sm3` | `Sm3Hasher` | 32 بايت |

### اشتقاق المفاتيح

| المعرّف | الصنف | العقد | ملاحظات |
|------------|-------|----------|--------|
| `hkdf-sha256` | `HkdfSha256` | `KeyDerivationInterface` | RFC 5869: IKM + salt + info |
| `pbkdf2-sha256` | `Pbkdf2Sha256` | `PasswordBasedKdfInterface` | كلمة المرور + الملح + عدد التكرارات (في الباني) |

النصوص المشفَّرة والبصمات ثنائية عادةً؛ ولتخزينها في JSON أو كنصوص، طبّق `base64_encode` / `base64_decode` بنفسك.

---

## الاستخدام

### 1. التشفير المتماثل: خوارزمية واحدة والسجل

```php
<?php

use Erikwang2013\Encryption\Encryptor\Aes256GcmEncryptor;
use Erikwang2013\Encryption\EncryptionManager;
use Erikwang2013\Encryption\EncryptorRegistry;

$key = random_bytes(32);
$encryptor = new Aes256GcmEncryptor($key);
$ciphertext = $encryptor->encrypt('plaintext');
$plaintext  = $encryptor->decrypt($ciphertext);

$registry = new EncryptorRegistry(new Aes256GcmEncryptor($key));
$manager = new EncryptionManager($registry, 'aes-256-gcm');
$blob = $manager->encrypt('data');
```

مصنع المفتاح الرئيسي: تشتق `EncryptionManagerFactory::fromMasterKey($masterKey32, 'aes-256-gcm')` مفاتيح فرعية لكل خوارزمية، وتسجّل **aes-256-gcm** و**aes-256-cbc-hmac** و**sm4-cbc** و**zuc-128** و**sodium-xchacha20** (إذا كانت ext-sodium متاحة) دفعة واحدة. يستخدم الاشتقاق `'v1'` افتراضيًا؛ ومرّر `'v2'` كوسيط ثالث للحصول على ترتيب وسائط HMAC المصحَّح (الاثنان غير قابلين للقراءة أحدهما بالآخر — انظر §8).

### 2. التشفير غير المتماثل

```php
<?php

use Erikwang2013\Encryption\Asymmetric\Sm2AsymmetricCipher;
use Erikwang2013\Encryption\AsymmetricCipherRegistry;
use Erikwang2013\Encryption\AsymmetricCryptoManager;
use Erikwang2013\Encryption\Guomi\Sm2EncryptionService;

// requires ext-gmp
$pair = Sm2EncryptionService::generateKeyPairHex();

$cipher = new Sm2AsymmetricCipher();
$hexCipher = $cipher->encrypt('plaintext', $pair->getPublicKey());
$plain = $cipher->decrypt($hexCipher, $pair->getPrivateKey());

$mgr = new AsymmetricCryptoManager(new AsymmetricCipherRegistry($cipher), 'sm2');
$hexCipher2 = $mgr->encrypt('plaintext', $pair->getPublicKey());
```

### 3. التجزئة

```php
<?php

use Erikwang2013\Encryption\Hash\Sha256Hasher;
use Erikwang2013\Encryption\Guomi\Sm3Hasher;
use Erikwang2013\Encryption\HasherRegistry;
use Erikwang2013\Encryption\HashingManager;

$registry = new HasherRegistry(
    new Sha256Hasher(),
    new Sm3Hasher(),
);
$hashing = new HashingManager($registry, 'sha256');
$bin = $hashing->digest('data');
$hex = $hashing->digestHex('data', 'sm3');
```

### 4. اشتقاق المفاتيح (HKDF / PBKDF2)

```php
<?php

use Erikwang2013\Encryption\Kdf\HkdfSha256;
use Erikwang2013\Encryption\Kdf\Pbkdf2Sha256;
use Erikwang2013\Encryption\KeyDerivationManager;
use Erikwang2013\Encryption\KeyDerivationRegistry;
use Erikwang2013\Encryption\PasswordBasedKdfManager;
use Erikwang2013\Encryption\PasswordBasedKdfRegistry;

// Derive subkey from high-entropy material (e.g. TLS, envelope subkeys)
$hkdf = new HkdfSha256();
$subKey = $hkdf->derive($ikm32, $salt, 32, 'app:v1');

$kdfMgr = new KeyDerivationManager(new KeyDerivationRegistry($hkdf), 'hkdf-sha256');

// Derive from user password (for password storage prefer password_hash / Argon2, etc.)
$pbkdf2 = new Pbkdf2Sha256(iterations: 600_000);
$derived = $pbkdf2->deriveFromPassword('user password', random_bytes(16), 32);

$pwdMgr = new PasswordBasedKdfManager(new PasswordBasedKdfRegistry($pbkdf2), 'pbkdf2-sha256');
```

### 5. الخوارزميات الوطنية الصينية (SM3 / SM4 / ZUC / SM2)

```php
<?php

use Erikwang2013\Encryption\Guomi\Sm2EncryptionService;
use Erikwang2013\Encryption\Guomi\Sm3Hasher;
use Erikwang2013\Encryption\Guomi\Sm4CbcEncryptor;
use Erikwang2013\Encryption\Guomi\ZucEncryptor;

$sm3 = new Sm3Hasher();
$bin = $sm3->digest('data');

$sm4Key = random_bytes(16);
$sm4 = new Sm4CbcEncryptor($sm4Key);
$blob = $sm4->encrypt('plaintext');

$zuc = new ZucEncryptor(random_bytes(16));
$blob2 = $zuc->encrypt('plaintext');

// SM2: see asymmetric example above or Sm2EncryptionService
```

أما الخوارزميات SM1 وSM7 وSM9: فترفع `UnavailableNationalAlgorithms::sm1()` ونظيراتها الاستثناء `UnsupportedNationalAlgorithmException`.

### 6. الإضافات المخصصة

- التشفير المتماثل: طبّق `EncryptorInterface` (`SymmetricCipherInterface`)، ثم سجّلها في `EncryptorRegistry`.
- التشفير غير المتماثل: طبّق `AsymmetricCipherInterface`، ثم سجّلها في `AsymmetricCipherRegistry`.
- التجزئة: طبّق `HasherInterface`، ثم سجّلها في `HasherRegistry`.
- اشتقاق المفاتيح: طبّق `KeyDerivationInterface` أو `PasswordBasedKdfInterface`، ثم سجّلها في الـ `Registry` المطابق.

### 7. الاستثناءات

ترفع حالات الفشل `Erikwang2013\Encryption\Exception\EncryptionException`؛ أما الخوارزميات الوطنية غير المتاحة فتستخدم `UnsupportedNationalAlgorithmException`. التقط الاستثناءات وسجّلها في كود التطبيق، ولا تفشِ التفاصيل للعملاء.

### 8. مخطط اشتقاق المفاتيح v1 → v2 (ترحيل اختياري)

**ما كان الخطأ.** عند اشتقاق المفاتيح الفرعية لكل خوارزمية ومفاتيح MAC الخاصة بـ `aes-256-cbc-hmac` و`sm4-cbc` و`zuc-128`، كان `hash_hmac($algo, $data, $key)` يُستدعى مع تمرير تسمية الاستخدام الثابتة كـ**مفتاح** لـ HMAC والمادة السرية كـ**رسالة** — أي أن الوسيطين كانا مقلوبين. ويجب أن يكون المفتاح في HMAC هو المادة السرية.

**لماذا لا يمكن استغلالها.** تسمية الاستخدام ثابت عام، والمادة السرية لا تزال تدخل في HMAC؛ والمهاجم الذي لا يملك المفتاح الرئيسي (أو مفتاح التشفير) لا يشتق شيئًا ولا يزوّر شيئًا. ولم يكن الخطأ إلا في ترتيب الوسائط، لا في قوة الاشتقاق.

**كيفية التبديل.** مرّر `'v2'` كوسيط ثالث. وإذا حذفته بقي السلوك الحالي كما هو بايتًا ببايت، فلا يتغير أي موضع استدعاء قائم:

```php
$v1 = EncryptionManagerFactory::fromMasterKey($master);                       // default: unchanged behaviour
$v2 = EncryptionManagerFactory::fromMasterKey($master, 'aes-256-gcm', 'v2');  // corrected HMAC order
```

تقبل كل أداة تشفير تعتمد على MAC المفتاح نفسه كوسيط اختياري أخير — `new Sm4CbcEncryptor($sm4Key, macDerivation: 'v2')`. واسم المخطط غير المعروف يرمي `EncryptionException` بدلًا من العودة الصامتة إلى v1.

**الترحيل.** يشتق v1 وv2 مفاتيح فرعية ومفاتيح MAC *مختلفة*، لذا لا يمكن تبادلهما: فمدير v2 لا يستطيع فك تشفير نص v1، ومدير v1 لا يستطيع فك تشفير نص v2 (فشل MAC / المصادقة). ولا توجد علامة على المخطط في البيانات المنقولة — فكلاهما يكتب بادئة الحمولة `v2` ذاتها — لذلك يصعب أثناء الترحيل تمييز القراءة بالمخطط الخطأ عن نص مشفَّر متلاعب به: فكلاهما يظهر كفشل في MAC. سجّل المخطط المستخدم في كل قراءة أثناء الترحيل، وتوقّع أن تكون هذه الأخطاء ناتجة عن عدم توافق في المخطط قبل أن تشك في تلف البيانات. ابنِ المديرين من المفتاح الرئيسي نفسه واقرأ أولًا ثم اكتب:

```php
$v1 = EncryptionManagerFactory::fromMasterKey($master);                       // read legacy data
$v2 = EncryptionManagerFactory::fromMasterKey($master, 'aes-256-gcm', 'v2');  // write new data
$plain = $v1->decrypt($legacyBlob, 'aes-256-cbc-hmac');                       // 1. decrypt with v1
$blob  = $v2->encrypt($plain, 'aes-256-cbc-hmac');                            // 2. re-encrypt with v2
```

أعد تشفير البيانات المخزّنة (بما فيها الجلسات والرموز) وأخرج مدير v1 من الخدمة متى لم يبقَ أي نص مشفَّر بـ v1. المفتاح الرئيسي نفسه لا يتغير: فتغيير مخطط الاشتقاق ليس تدويرًا للمفاتيح.

**لا علاقة له ببادئة الحمولة.** الـ `v2` في بنية الحمولة `v2 | IV | MAC | ciphertext` هو إصدار *صيغة النص المشفَّر* (ويغطي الـ MAC أيضًا اسم الخوارزمية)، وليس مخطط الاشتقاق هذا — فكلا المخططين يكتب الحمولة `v2`، وتبقى الكتل القديمة `v1` قابلة للقراءة. لا تعد تسمية البادئة.

---

## بنية المشروع

```text
encryption/
├── src/
│   ├── Contract/                    واجهات الإمكانات — العقد العام:
│   │                                SymmetricCipherInterface (alias EncryptorInterface),
│   │                                AsymmetricCipherInterface, HasherInterface,
│   │                                KeyDerivationInterface, PasswordBasedKdfInterface
│   ├── Encryptor/                   Aes256GcmEncryptor, OpenSslAes256CbcEncryptor,
│   │                                SodiumXChaCha20Encryptor
│   ├── Asymmetric/                  Sm2AsymmetricCipher
│   ├── Hash/                        Sha256Hasher
│   ├── Kdf/                         HkdfSha256, Pbkdf2Sha256
│   ├── Guomi/                       Sm2EncryptionService, Sm3Hasher, Sm4CbcEncryptor,
│   │                                ZucEncryptor, UnavailableNationalAlgorithms
│   │   └── Internal/ZucEngine.php   محرّك تدفّق مفاتيح ZUC
│   ├── Internal/                    EncryptThenMacBlob trait (encrypt-then-MAC مشترك)
│   ├── Exception/                   EncryptionException,
│   │                                UnsupportedNationalAlgorithmException
│   ├── AbstractRegistry.php         مخزن المعرّف ← التطبيق، تتقاسمه السجلات
│   ├── AbstractManager.php          shared manager base: registry + default identifier
│   ├── EncryptorRegistry.php        AsymmetricCipherRegistry.php, HasherRegistry.php,
│   │                                KeyDerivationRegistry.php, PasswordBasedKdfRegistry.php
│   ├── EncryptionManager.php        AsymmetricCryptoManager.php, HashingManager.php,
│   │                                KeyDerivationManager.php, PasswordBasedKdfManager.php
│   ├── EncryptionManagerFactory.php المفتاح الرئيسي ← مفاتيح فرعية لكل خوارزمية ← السجل
│   └── Mascot.php                   واجهة اختيارية للتميمة (SVG / ASCII)؛ لا يستدعيها كود التشفير أبدًا
├── tests/                           مجموعات PHPUnit: العقود والسجلات والمدراء
│                                    واختبارات الخوارزميات مع مساعدات TestCase
├── docs/                            التميمة ومخططات التصميم
│   ├── mascot.svg                   تميمة المشروع (Locky)
│   ├── architecture-design.svg      مُضمَّن في «نظرة عامة على البنية»
│   ├── functional-design.svg        مُضمَّن في «التصميم الوظيفي»
│   ├── lifecycle.svg                مُضمَّن في «دورة حياة الطلب»
│   └── i18n/                        هذا الـ README بـ 12 لغة أخرى، ولكل منها
│   │                                نسخ مترجمة من المخططات (+ labels/*.json)
├── examples/plain-php/              تكامل Vanilla PHP قابل للتشغيل (bootstrap + عرض توضيحي)
├── scripts/i18n-build-svg.php       يبني docs/i18n/<lang>/*.svg من قواميس التسميات
├── .github/workflows/tests.yml      تشغيل phpunit على PHP 8.0–8.6 في CI (gmp + sodium)
├── composer.json                    تحميل psr-4 التلقائي، PHP ^8.0، اعتمادية phpunit للتطوير
├── phpunit.xml.dist
├── SECURITY.md                      سياسة الإفصاح عن الثغرات
└── README.md  README.zh-CN.md
```

| المسار | الغرض |
|------|---------|
| `src/Contract/` | واجهات الإمكانات (`EncryptorInterface`، `HasherInterface`، …) |
| `src/Encryptor/`, `src/Asymmetric/`, `src/Hash/`, `src/Kdf/` | تطبيقات الخوارزميات |
| `src/Guomi/` | التشفير الوطني الصيني و`UnavailableNationalAlgorithms` |
| `src/Internal/` | `EncryptThenMacBlob` — encrypt-then-MAC المشترك بين CBC وSM4 وZUC |
| `src/Exception/` | `EncryptionException` وغيره |
| `*Registry.php`, `*Manager.php`, `EncryptionManagerFactory.php` | السجلات والواجهات ومصنع المفتاح الرئيسي |
| `docs/*.svg` | التميمة ومخططات التصميم المُضمَّنة في هذا الملف |

بادئة النطاق (namespace): `Erikwang2013\Encryption\`، وهي متوافقة مع `psr-4` في Composer.

---

## الأسئلة الشائعة

**يبلّغ Composer عن تعارض في إصدار PHP**

تشترط هذه الحزمة `php ^8.0`. فإذا كان التطبيق ما زال يعمل على PHP 8.0 أو أقل، فحدّث PHP أو لا تستخدم هذه الحزمة.

**`sodium-xchacha20` غير متاحة**

ثبّت إضافة `sodium` وفعّلها (`ext-sodium`). وبدونها يفشل `EncryptionManagerFactory::fromMasterKey(..., 'sodium-xchacha20')`؛ فاستخدم `aes-256-gcm` بدلًا منها.

**أخطاء في SM2 أو فشل في توليد المفاتيح**

ثبّت **`ext-gmp`** وفعّلها. فـ SM2 يعتمد على الأعداد الصحيحة الكبيرة، وبدون GMP لا يمكن ضمان السلوك.

**تخزين النص المشفَّر في قاعدة بيانات أو JSON**

استخدم `BLOB` للأعمدة الثنائية؛ وإذا لزمك التخزين النصي، فرمّز النص المشفَّر وقيم IV بـ **`base64_encode`**، ثم فكّ الترميز بـ **`base64_decode`** قبل فك التشفير.

**الفرق عن `encrypt()` / `Crypt` في Laravel**

تستهدف واجهة Laravel تسلسل بيانات الإطار وملفات تعريف الارتباط؛ أما هذه المكتبة فتستهدف **معرّفات الخوارزميات الصريحة، والسجلات المتعددة، والخوارزميات الوطنية، وHKDF/PBKDF2** وغيرها. ويمكنهما التعايش — لكن لا تخلط المفاتيح بينهما إلا إذا وحّدت الصيغ بنفسك.

---

## ملاحظات أمنية

1. **المفاتيح**: استخدم `random_bytes()` أو KMS للحصول على مفاتيح عالية العشوائية؛ ولا تستخدم كلمات المرور الخام مفاتيحَ لـ AES أبدًا — بل مدّها أولًا بـ **PBKDF2 / Argon2**.
2. **الخوارزميات**: فضّل **AES-256-GCM** أو **Sodium** للأنظمة الجديدة؛ واستخدم **SM3/SM4/ZUC/SM2** حيث تُشترط؛ و**HKDF** لتوسيع المفاتيح الفرعية؛ وأما **PBKDF2** لمدّ كلمات المرور فاستخدم له عدد تكرارات كافيًا وملحًا عشوائيًا.
3. **النقل**: استخدم TLS دائمًا أثناء النقل؛ فهذه المكتبة تتولى التشفير على مستوى الحقول والبصمات.
4. **الترحيل**: تتبّع `identifier` مع كل إصدار خوارزمية، حتى يمكن فك تشفير البيانات القديمة وإعادة تشفيرها.
5. **فصل المفاتيح**: اشتق مفتاحًا مختلفًا لكل خوارزمية (المصنع يفعل ذلك بالفعل)؛ لا تمرر المفتاح الخام نفسه إلى أداتي تشفير. الحمولات القديمة `v1` غير مرتبطة بخوارزمية — أعد تشفيرها للحصول على ارتباط `v2`.
6. **قناة جانبية لـ SM2**: يستخدم فك تشفير SM2 ضرب النقاط double-and-add غير الثابت زمنيًا من `pohoc/crypto-sm`؛ للمتطلبات العالية أو المضيفات المشتركة، فضّل HSM أو تطبيق SM2 مُدقَّقًا.
7. **وجدت ثغرة؟** أبلغ عنها بشكل خاص — راجع [`SECURITY.md`](../../../SECURITY.md).

---

## تشغيل الاختبارات

بعد الاستنساخ:

```bash
composer install
composer test
```

وهو مكافئ لـ `./vendor/bin/phpunit tests/`. وإذا أضفت ملف `phpunit.xml`، فوجّه إليه سكربت `test` في `composer.json`.

تحتوي المجموعة حاليًا على **267 اختبارًا / 4635 تأكيدًا** (مع تفعيل `ext-gmp` و`ext-sodium` كما في CI)، وتنجح على PHP 8.0–8.6 بما في ذلك PHP 8.5.6 وPHP 8.6.1. عند تحميل `ext-gmp` يتم تخطي 5 اختبارات تتحقق من سلوك غياب GMP؛ وبدون `ext-gmp` يتم تخطي اختبارات SM2 التي تتطلب GMP بدلًا منها (9 متخطاة إجمالًا).

---

## شكرًا لدعمكم

| WeChat Pay | Alipay |
|:---:|:---:|
| <img src="../../weixinpay.png" alt="الدفع عبر WeChat Pay" width="130" height="130" /> | <img src="../../alipay.png" alt="الدفع عبر Alipay" width="130" height="130" /> |

---

## الترخيص

MIT (انظر حقل `license` في `composer.json`).

<!-- pet-expressions:start -->
## 项目宠物表情形态 · Locky

<table align="center">
<tr><td align="center"><img src="../../../docs/pet-expressions/smile.svg" width="88" alt="笑"><br><b>笑</b><br><code>:emoji-smile:</code></td><td align="center"><img src="../../../docs/pet-expressions/joy.svg" width="88" alt="欢乐"><br><b>欢乐</b><br><code>:emoji-joy:</code></td><td align="center"><img src="../../../docs/pet-expressions/cry.svg" width="88" alt="哭"><br><b>哭</b><br><code>:emoji-cry:</code></td><td align="center"><img src="../../../docs/pet-expressions/depressed.svg" width="88" alt="沮丧"><br><b>沮丧</b><br><code>:emoji-depressed:</code></td><td align="center"><img src="../../../docs/pet-expressions/terrified.svg" width="88" alt="惊恐"><br><b>惊恐</b><br><code>:emoji-terrified:</code></td><td align="center"><img src="../../../docs/pet-expressions/angry.svg" width="88" alt="愤怒"><br><b>愤怒</b><br><code>:emoji-angry:</code></td></tr>
<tr><td align="center"><img src="../../../docs/pet-expressions/coquettish.svg" width="88" alt="撒娇"><br><b>撒娇</b><br><code>:emoji-coquettish:</code></td><td align="center"><img src="../../../docs/pet-expressions/cute.svg" width="88" alt="卖萌"><br><b>卖萌</b><br><code>:emoji-cute:</code></td><td align="center"><img src="../../../docs/pet-expressions/pleasing.svg" width="88" alt="讨好"><br><b>讨好</b><br><code>:emoji-pleasing:</code></td><td align="center"><img src="../../../docs/pet-expressions/knocking.svg" width="88" alt="敲打"><br><b>敲打</b><br><code>:emoji-knocking:</code></td><td align="center"><img src="../../../docs/pet-expressions/facepalm.svg" width="88" alt="捂脸"><br><b>捂脸</b><br><code>:emoji-facepalm:</code></td><td align="center"><img src="../../../docs/pet-expressions/tongue.svg" width="88" alt="吐舌头"><br><b>吐舌头</b><br><code>:emoji-tongue:</code></td></tr>
</table>

> 12 种彩色动态形态：笑 / 欢乐 / 哭 / 沮丧 / 惊恐 / 愤怒 / 撒娇 / 卖萌 / 讨好 / 敲打 / 捂脸 / 吐舌头。每个 SVG 自带表情、情绪特效与整体动效，并遵循 `prefers-reduced-motion`。
<!-- pet-expressions:end -->

<!-- assets-license:start -->
## 视觉资产授权 / Visual Assets License

本项目的项目宠物、图片、图标、表情（包括 `docs/pet-expressions/` 等目录下的
SVG / PNG）**不是开源资产**，版权归作者所有。未经书面许可不得复制、修改、再分发或
用于商业用途；商业使用需取得商业授权，联系 **erik@erik.xyz**。详见
[ASSETS-LICENSE.md](../../../ASSETS-LICENSE.md)。

> 代码部分仍遵循仓库原有 `LICENSE`；第三方素材（如明确标注的 Go Gopher 等）仍遵循其原许可证。
<!-- assets-license:end -->
