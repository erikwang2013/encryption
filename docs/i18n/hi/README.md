# erikwang2013/encryption

> 官网 / Website: [https://package.erik.xyz/encryption/](https://package.erik.xyz/encryption/)

**Languages:** [English](../en/README.md) | [简体中文](../../../README.zh-CN.md) | [한국어](../ko/README.md) | [Русский](../ru/README.md) | [Deutsch](../de/README.md) | [Français](../fr/README.md) | [Español](../es/README.md) | [Português](../pt/README.md) | **हिन्दी** | [العربية](../ar/README.md) | [বাংলা](../bn/README.md) | [Bahasa Indonesia](../id/README.md) | [日本語](../ja/README.md)

<p align="center">
  <img src="../../mascot.svg" alt="Locky, परियोजना का शुभंकर: एक ताला जिसमें सुनहरी चाबी है" width="150" height="150">
</p>

एक प्लग करने योग्य क्रिप्टोग्राफ़ी कॉम्पोनेंट लाइब्रेरी: एक एकीकृत कॉन्ट्रैक्ट (contract) के अंतर्गत यह **सममित एन्क्रिप्शन**, **असममित एन्क्रिप्शन**, **हैशिंग** और **कुंजी व्युत्पत्ति** (HKDF / PBKDF2) प्रदान करती है, जिसमें AES/Sodium तथा चीनी राष्ट्रीय एल्गोरिदम SM2/SM3/SM4/ZUC शामिल हैं। इसे Composer के माध्यम से इंस्टॉल किया जा सकता है।

**Locky**, ऊपर दिखने वाला ताला, इस परियोजना का शुभंकर है: यह हर एल्गोरिदम के लिए एक अलग कुंजी रखता है, हर कॉल पर नया IV बनाता है, और इसका कीहोल कभी कुछ नहीं बताता। आपका अपना ऐप भी इसे दिखा सकता है — `Mascot::svg()` HTML के लिए आर्टवर्क लौटाता है, `Mascot::ascii()` टर्मिनल बैनर, और `Mascot::NAME` का मान `Locky` है।

## परियोजना के बारे में

### यह क्या है

`erikwang2013/encryption` एक शुद्ध PHP क्रिप्टोग्राफ़ी कॉम्पोनेंट लाइब्रेरी है, जो PHP अनुप्रयोगों को **टाइप-सुरक्षित और विस्तारणीय** एन्क्रिप्शन, हैशिंग तथा कुंजी व्युत्पत्ति देती है। इसमें किसी फ़्रेमवर्क पर निर्भरता नहीं है और यह स्वतंत्र रूप से अथवा Laravel, ThinkPHP, Hyperf और webman के भीतर काम करती है।

नीचे आपको [परियोजना संरचना](#परियोजना-संरचना) के साथ-साथ [आर्किटेक्चर डिज़ाइन](#आर्किटेक्चर-का-अवलोकन), [कार्यात्मक डिज़ाइन](#कार्यात्मक-डिज़ाइन) और [अनुरोध जीवनचक्र](#अनुरोध-जीवनचक्र) के SVG आरेख मिलेंगे; आरेखों के स्रोत [`docs/`](../../) में हैं।

### यह क्यों मौजूद है

PHP का क्रिप्टोग्राफ़ी परिदृश्य बिखरा हुआ है: Laravel अपना अलग `Crypt` देता है, चीनी राष्ट्रीय एल्गोरिदम (SM2/SM3/SM4) के लिए कोई एकीकृत Composer पैकेज नहीं है, और कुंजी व्युत्पत्ति की मूल क्रियाओं (HKDF/PBKDF2) के लिए कोई साझा इंटरफ़ेस नहीं है। यह लाइब्रेरी मुख्यधारा के सममित/असममित/हैश/KDF एल्गोरिदम को **एक ही कॉन्ट्रैक्ट प्रणाली** के अंतर्गत लाती है, ताकि:

- **अनुप्रयोग कोड केवल इंटरफ़ेस पर निर्भर रहता है** — एल्गोरिदम बदलने पर व्यावसायिक लॉजिक में कोई बदलाव नहीं करना पड़ता
- **गुओमी (Guomi) एल्गोरिदम को प्रथम श्रेणी का समर्थन** — इन्हें AES/Sodium की तरह ही उसी Manager से कॉल करें
- **कुंजी प्रबंधन मानकीकृत है** — एक मास्टर कुंजी से हर एल्गोरिदम की अलग उप-कुंजी व्युत्पन्न करें, जिससे अलग-अलग सिफ़रों में कुंजी का पुनरुपयोग न हो
- **सुरक्षित डिफ़ॉल्ट अंतर्निहित हैं** — प्रमाणित एन्क्रिप्शन (GCM / encrypt-then-MAC), यादृच्छिक IV और constant-time तुलना बिना किसी अतिरिक्त प्रयास के उपलब्ध हैं

### उपयोग के क्षेत्र

- फ़ील्ड-स्तरीय एन्क्रिप्शन (फ़ोन नंबर या आईडी नंबर जैसी व्यक्तिगत जानकारी को डेटाबेस में सहेजने से पहले एन्क्रिप्ट करना)
- एक साथ कई एल्गोरिदम का उपयोग और क्रमिक माइग्रेशन (जैसे AES-256-CBC से AES-256-GCM)
- गुओमी-अनुपालन वाले बैक-ऑफ़िस सिस्टम (SM2 असममित, SM3 हैशिंग, SM4 सममित, ZUC स्ट्रीम सिफ़र)
- API हस्ताक्षर और सत्यापन (HMAC / SHA-256 / SM3)
- पासवर्ड या मास्टर कुंजी से उप-कुंजी व्युत्पत्ति (PBKDF2 / HKDF)

## विषय-सूची

- [फ़्रेमवर्क संगतता](#फ़्रेमवर्क-संगतता)
- [प्रत्येक फ़्रेमवर्क के लिए एकीकरण](#प्रत्येक-फ़्रेमवर्क-के-लिए-एकीकरण)
- [त्वरित शुरुआत](#त्वरित-शुरुआत)
- [आर्किटेक्चर का अवलोकन](#आर्किटेक्चर-का-अवलोकन)
- [कार्यात्मक डिज़ाइन](#कार्यात्मक-डिज़ाइन)
- [अनुरोध जीवनचक्र](#अनुरोध-जीवनचक्र)
- [आवश्यकताएँ](#आवश्यकताएँ)
- [इंस्टॉलेशन](#इंस्टॉलेशन)
- [अंतर्निहित एल्गोरिदम और पहचानकर्ता](#अंतर्निहित-एल्गोरिदम-और-पहचानकर्ता)
- [उपयोग](#उपयोग)
- [परियोजना संरचना](#परियोजना-संरचना)
- [अक्सर पूछे जाने वाले प्रश्न](#अक्सर-पूछे-जाने-वाले-प्रश्न)
- [सुरक्षा नोट्स](#सुरक्षा-नोट्स)
- [परीक्षण चलाना](#परीक्षण-चलाना)
- [लाइसेंस](#लाइसेंस)

---

## फ़्रेमवर्क संगतता

यह पैकेज किसी भी वेब फ़्रेमवर्क पर **निर्भर नहीं** करता। यह केवल क्लास और ऑटोलोडिंग वाली एक Composer लाइब्रेरी के रूप में आता है। अपने अनुप्रयोग में `composer require erikwang2013/encryption` चलाएँ; राउटिंग, कंटेनर और कॉन्फ़िगरेशन से इसका कोई संबंध नहीं है।

आपको **PHP ≥ 8.0** तथा [आवश्यकताएँ](#आवश्यकताएँ) में दिए गए एक्सटेंशन/निर्भरताएँ चाहिए। इनके साथ निम्नलिखित फ़्रेमवर्क संस्करण काम करते हैं (प्रत्येक फ़्रेमवर्क के अपने क्रिप्टो API के साथ-साथ; आवश्यकता अनुसार `EncryptionManager` आदि इंजेक्ट करें): CI **PHP 8.0–8.6** (8.5 और 8.6 सहित) पर पूरा टेस्ट सूट चलाता है।

| फ़्रेमवर्क | टिप्पणियाँ |
|-----------|--------|
| **Laravel** 7 / 8 / 9 / 10 / 11 | **PHP 8.0+** रनटाइम में इंस्टॉल करें। केवल Laravel 7, जो अभी भी PHP 7.x पर चलता है, इस पैकेज की शर्त पूरी नहीं करता—पहले PHP अपग्रेड करें। |
| **ThinkPHP** 6 / 8 | पैकेज को ऐप के मानक `composer.json` के `require` में जोड़ें। PHP 8.5/8.6 के साथ साफ़ ThinkPHP 8 ऐप में सत्यापित (`php think service:discover` का एग्ज़िट कोड 0)। |
| **Hyperf** 2 / 3 | सेवा के `composer.json` में जोड़ें; जैसा आप Hyperf में सामान्यतः करते हैं, वैसे ही `config` में सिंगलटन या फ़ैक्टरी रजिस्टर करें। |
| **webman** 1 / 2 | परियोजना की जड़ में `composer require` चलाएँ; बिज़नेस क्लास या `support` हेल्पर से उपयोग करें। |

### प्रत्येक फ़्रेमवर्क के लिए एकीकरण

Laravel के लिए कोई समर्पित ServiceProvider या ThinkPHP के लिए कोई बिहेवियर बंडल **नहीं** है। आप `EncryptionManager` (या अन्य मैनेजर) को अपने फ़्रेमवर्क के **DI कंटेनर** या **सिंगलटन फ़ैक्टरी** में रजिस्टर करते हैं, और कॉन्फ़िग या एनवायरनमेंट से 32-बाइट की मास्टर कुंजी लोड करते हैं। नीचे दिए गए स्निपेट न्यूनतम हैं; कुंजी सामग्री (`.env`, KMS, कॉन्फ़िग सेवाएँ) के लिए **अपनी सुरक्षा नीति का पालन करें**—सीक्रेट को हार्ड-कोड न करें।

**Laravel (`App\Providers\AppServiceProvider` अथवा कोई समर्पित ServiceProvider)**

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

`app(\Erikwang2013\Encryption\EncryptionManager::class)` से इसे रिज़ॉल्व करें। यह Laravel के `Crypt` / `encrypt()` का **विकल्प नहीं** है: यह लाइब्रेरी फ़ील्ड-स्तरीय एन्क्रिप्शन और बहु-एल्गोरिदम रजिस्ट्री के लिए बनी है; Laravel के हेल्पर फ़्रेमवर्क सीरियलाइज़ेशन, कुकीज़ आदि संभालते हैं।

**ThinkPHP 6 / 8 (`common.php` में सेवा क्लास या फ़ैक्टरी)**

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

PHP 8.5/8.6 के साथ एक साफ़ ThinkPHP 8 ऐप में सत्यापित: `composer require` के बाद `php think service:discover` एग्ज़िट कोड 0 के साथ पूरा होता है और `app_encryption_manager()` `EncryptionManager` रिज़ॉल्व करता है। यह पैकेज Composer ऑटोलोड में कोई ग्लोबल हेल्पर फ़ंक्शन रजिस्टर नहीं करता, इसलिए यह ThinkPHP के `app()`, `env()`, `config()`, `event()` या `base_path()` हेल्पर से टकराता नहीं है।

आप `app\service` के अंतर्गत `EncryptionService` भी परिभाषित कर सकते हैं और परीक्षणों में आसान मॉकिंग के लिए इसे कंट्रोलर में इंजेक्ट कर सकते हैं।

**Hyperf 2 / 3 (`config/autoload/dependencies.php` अथवा एनोटेशन फ़ैक्टरी)**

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

कोरूटीन मोड में, यदि कुंजियाँ रिमोट कॉन्फ़िग से आती हैं, तो पार्स किए गए मान को कैश करें।

**webman 1 / 2**

`EncryptionManager` को `config/plugin.php` के ग्लोबल `support` कंटेनर पर, किसी कस्टम `bootstrap` में, या यदि आप वह पैटर्न उपयोग करते हैं तो `support/bootstrap.php` में रजिस्टर करें; अथवा सेवा क्लासों के भीतर `EncryptionManagerFactory::fromMasterKey(...)` से बनाएँ। webman किसी विशिष्ट कंटेनर को अनिवार्य नहीं करता—**अपनी परियोजना की परंपराओं का पालन करें**।

**वनीला PHP (बिना फ़्रेमवर्क)**

यहाँ कोई कंटेनर नहीं है जिसमें रजिस्टर किया जाए: प्रोजेक्ट रूट में `composer require` चलाएँ, फिर मैनेजर एक बार बनाकर उसी को दोबारा इस्तेमाल करें। इस अनुभाग का चलाने योग्य संस्करण [`examples/plain-php/`](../../../examples/plain-php) में है — `php examples/plain-php/demo.php` एन्क्रिप्शन → संग्रहण → पढ़ना → डिक्रिप्शन → छेड़छाड़ पहचान का पूरा चक्र दिखाता है।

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

शुद्ध PHP प्रोजेक्ट के लिए नोट: महँगा हिस्सा फ़ैक्टरी है (यह हर सबकी व्युत्पन्न करती है और हर एन्क्रिप्टर रजिस्टर करती है), इसलिए इसे प्रति प्रोसेस एक बार बुलाएँ और हर क्वेरी के बजाय उसी इंस्टेंस को दोबारा इस्तेमाल करें; कुंजी को प्रोसेस के एनवायरनमेंट या अपने सीक्रेट स्टोर में रखें और उसका बैकअप रखें — इसे खोने का अर्थ डेटा खोना है; पढ़ते समय `EncryptionException` पकड़ें और कारण क्लाइंट को लौटाने के बजाय सर्वर-साइड लॉग करें; सिफ़रटेक्स्ट बाइनरी होता है, इसलिए `base64_encode(...)` को `TEXT` कॉलम में या कच्चे बाइट्स को `BLOB` कॉलम में संग्रहीत करें।

### इस लाइब्रेरी से असंबंधित

- फ़्रेमवर्क अपग्रेड (जैसे Laravel 10 → 11) के लिए यहाँ सामान्यतः API में बदलाव **आवश्यक नहीं** होता। यदि Composer PHP संस्करण का टकराव बताए, तो `composer.json` में इस पैकेज की `php` शर्त का पालन करें।
- चीनी राष्ट्रीय **SM2** के लिए **`ext-gmp`** आवश्यक है; इसके बिना संबंधित क्लास फ़्रेमवर्क चाहे कोई भी हो, रनटाइम पर विफल हो जाती हैं।

---

## त्वरित शुरुआत

1. अपनी परियोजना की जड़ में: `composer require erikwang2013/encryption:^2.0` (या आपकी प्रकाशित संस्करण शर्त)।
2. सुनिश्चित करें कि `php -v` **8.0+** है और `openssl` सक्षम है; `sodium-xchacha20` या SM2 के लिए आवश्यकतानुसार `sodium` और/या `gmp` एक्सटेंशन इंस्टॉल करें।
3. `use Erikwang2013\Encryption\...` करें और [उपयोग](#उपयोग) में वर्णित अनुसार `EncryptionManager`, हैशिंग, KDF आदि चुनें।

---

## आर्किटेक्चर का अवलोकन

क्षमताओं को चार कॉन्ट्रैक्ट परिवारों में बाँटा गया है, जिनमें से प्रत्येक की अपनी रजिस्ट्री और संयोजन तथा परीक्षण के लिए वैकल्पिक फ़साड (`*Manager`) है। हर परिवार का आकार एक जैसा है — कॉन्ट्रैक्ट इंटरफ़ेस → रजिस्ट्री → फ़साड → इम्प्लीमेंटेशन — और `EncryptionManagerFactory` सममित परिवार को एक ही मास्टर कुंजी से जोड़ती है।

![आर्किटेक्चर डिज़ाइन: अनुप्रयोग कोड फ़साड को कॉल करता है, फ़साड रजिस्ट्री के माध्यम से इम्प्लीमेंटेशन रिज़ॉल्व करता है, और हर इम्प्लीमेंटेशन कॉन्ट्रैक्ट पूरा करता है; फ़ैक्टरी हर एल्गोरिदम की उप-कुंजी व्युत्पन्न करती है](./architecture-design.svg)

स्रोत: [`docs/architecture-design.svg`](./architecture-design.svg)

| क्षमता | कॉन्ट्रैक्ट | रजिस्ट्री | फ़साड (डिफ़ॉल्ट एल्गोरिदम) |
|------------|----------|----------|----------------------------|
| सममित | `SymmetricCipherInterface` (`EncryptorInterface` उपनाम) | `EncryptorRegistry` | `EncryptionManager` |
| असममित | `AsymmetricCipherInterface` | `AsymmetricCipherRegistry` | `AsymmetricCryptoManager` |
| हैशिंग | `HasherInterface` | `HasherRegistry` | `HashingManager` |
| कुंजी व्युत्पत्ति (IKM) | `KeyDerivationInterface` | `KeyDerivationRegistry` | `KeyDerivationManager` |
| पासवर्ड-आधारित KDF | `PasswordBasedKdfInterface` | `PasswordBasedKdfRegistry` | `PasswordBasedKdfManager` |

डिज़ाइन नोट्स:

- **सममित**: इंस्टेंस एक निश्चित कुंजी से बंधे होते हैं; पेलोड बाइनरी होते हैं—बड़े पैमाने पर फ़ील्ड एन्क्रिप्शन के लिए उपयुक्त।
- **असममित**: हर कॉल में सार्वजनिक/निजी कुंजी सामग्री दी जाती है (प्रारूप इम्प्लीमेंटेशन तय करता है, जैसे SM2 हेक्स)।
- **हैशिंग**: एकतरफ़ा डाइजेस्ट, कोई गुप्त कुंजी नहीं (या मानक SM3-शैली हैशिंग)।
- **कुंजी व्युत्पत्ति**: **HKDF** उच्च-एन्ट्रॉपी कुंजी सामग्री को उप-कुंजियों में विस्तारित करता है; **PBKDF2** मानव पासवर्ड को खींचता है (यादृच्छिक साल्ट और अधिक पुनरावृत्तियों का उपयोग करें)।

---

## कार्यात्मक डिज़ाइन

छह क्षमता परिवार, जिनमें से प्रत्येक नीचे दिए गए पहचानकर्ताओं के साथ आता है। नया एल्गोरिदम जोड़ना यानी एक नई क्लास और एक `register()` कॉल — कोर में कुछ नहीं बदलता, और अनुप्रयोग कोड केवल इंटरफ़ेस पर निर्भर बना रहता है।

![कार्यात्मक डिज़ाइन: सममित एन्क्रिप्शन, असममित एन्क्रिप्शन, हैशिंग, कुंजी व्युत्पत्ति, पासवर्ड-आधारित KDF और चीनी राष्ट्रीय एल्गोरिदम, साथ ही डिज़ाइन सिद्धांत, सुरक्षा डिफ़ॉल्ट और विस्तार का मार्ग](./functional-design.svg)

स्रोत: [`docs/functional-design.svg`](./functional-design.svg)

| परिवार | पहचानकर्ता | यह किसके लिए है |
|--------|-----------|----------------|
| सममित | `aes-256-gcm`, `sodium-xchacha20`, `aes-256-cbc-hmac`, `sm4-cbc`, `zuc-128` | किसी भी आकार का फ़ील्ड-स्तरीय एन्क्रिप्शन, प्रति इंस्टेंस एक कुंजी बंधी |
| असममित | `sm2` | प्रति कॉल सार्वजनिक/निजी कुंजी सामग्री (हेक्स), `ext-gmp` आवश्यक |
| हैशिंग | `sha256`, `sm3` | हस्ताक्षर और अखंडता जाँच के लिए एकतरफ़ा डाइजेस्ट |
| कुंजी व्युत्पत्ति (IKM) | `hkdf-sha256` | उच्च-एन्ट्रॉपी कुंजी सामग्री को हर प्रयोजन की उप-कुंजियों में विस्तारित करना |
| पासवर्ड-आधारित KDF | `pbkdf2-sha256` | मानव पासवर्ड को खींचना (यादृच्छिक साल्ट, डिफ़ॉल्ट रूप से 600 000 पुनरावृत्तियाँ) |
| गुओमी | SM2 / SM3 / SM4 / ZUC | उन्हीं कॉन्ट्रैक्ट के माध्यम से राष्ट्रीय एल्गोरिदम; SM1 / SM7 / SM9 `UnsupportedNationalAlgorithmException` फेंकते हैं |

---

## अनुरोध जीवनचक्र

बूटस्ट्रैप प्रति प्रोसेस एक बार होता है; एन्क्रिप्ट और डिक्रिप्ट प्रति-अनुरोध का हॉट पाथ हैं। हर पेलोड के साथ एक संस्करण उपसर्ग (`v2`) रहता है, इसलिए आज लिखा गया सिफ़रटेक्स्ट रोटेशन के बाद भी पढ़ा जा सकता है।

![अनुरोध जीवनचक्र: 32-बाइट की मास्टर कुंजी प्रदान करें, उप-कुंजियाँ व्युत्पन्न करें, इम्प्लीमेंटेशन रजिस्टर करें, यादृच्छिक IV के साथ एन्क्रिप्ट करें, संस्करणयुक्त ब्लॉब सहेजें, फिर रिज़ॉल्व, सत्यापन और डिक्रिप्ट करें — साथ ही रोटेशन और विफलता की स्थितियाँ](./lifecycle.svg)

स्रोत: [`docs/lifecycle.svg`](./lifecycle.svg)

1. **प्रदान** — `.env` या KMS से 32-बाइट की मास्टर कुंजी; फ़ैक्टरी किसी अन्य लंबाई को अस्वीकार करती है।
2. **व्युत्पन्न और रजिस्टर** — `EncryptionManagerFactory::fromMasterKey()` HMAC-SHA256 की सहायता से हर एल्गोरिदम के लिए एक उप-कुंजी व्युत्पन्न करता है (हर एक के लिए अलग info लेबल) और सभी एन्क्रिप्टर एक साथ रजिस्टर करता है।
3. **एन्क्रिप्ट** — `$manager->encrypt($data, 'aes-256-gcm')`; हर कॉल पर यादृच्छिक IV/nonce बनाया जाता है और सिफ़रटेक्स्ट पर tag या MAC की गणना की जाती है।
4. **सहेजें** — बाइनरी ब्लॉब `v2 | IV | tag/MAC | ciphertext` किसी `BLOB` कॉलम में जाता है, या टेक्स्ट भंडारण के लिए `base64_encode` किया जाता है।
5. **डिक्रिप्ट** — सहेजा गया पहचानकर्ता इम्प्लीमेंटेशन चुनता है, उपसर्ग और लंबाई की जाँच होती है, tag/MAC की तुलना constant time में होती है, और तभी प्लेनटेक्स्ट लौटाया जाता है। कोई भी विफलता `EncryptionException` उठाती है।

---

## आवश्यकताएँ

| मद | विवरण |
|------|---------|
| PHP | `^8.0` (ऊपर दिए गए फ़्रेमवर्क के साथ प्रयोग करने पर यही शर्त लागू होगी; CI में PHP 8.0–8.6 पर परीक्षित) |
| एक्सटेंशन | `ext-openssl` (आवश्यक) |
| एक्सटेंशन | `ext-sodium` (वैकल्पिक, `sodium-xchacha20` के लिए) |
| एक्सटेंशन | `ext-gmp` (वैकल्पिक, **SM2** एन्क्रिप्शन/डिक्रिप्शन और कुंजी निर्माण) |
| Composer | `pohoc/crypto-sm` (निर्भरता; SM2/SM3/SM4 रैपर) |

SM3 लिंक किए गए OpenSSL द्वारा `sm3` प्रदान किए जाने पर (OpenSSL 1.1.1+) उसका नेटिव कार्यान्वयन उपयोग करता है; अन्यथा यह `pohoc/crypto-sm` के शुद्ध-PHP कार्यान्वयन पर वापस जाता है — आउटपुट बाइट-दर-बाइट समान, परंतु बहुत धीमा (मेमोरी में द्विघातीय: एक 1 MiB डाइजेस्ट के लिए ~490 MB और ~85 s, नेटिव रूप से ~4 MB पर ~60 MB/s)। SM4-CBC के लिए OpenSSL का `sm4-cbc` सिफ़र (OpenSSL 1.1.1+) आवश्यक है; शुद्ध-PHP फ़ॉलबैक नहीं है।

## इंस्टॉलेशन

### स्थानीय पथ से (विकास)

उपयोग करने वाली परियोजना के `composer.json` में:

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

फिर:

```bash
composer update erikwang2013/encryption
```

### Git / Packagist से (रिलीज़ के बाद)

```bash
composer require erikwang2013/encryption:^2.0
```

(रिपॉज़िटरी को सुलभ Git रिमोट और Composer स्रोत पर पुश करें, अथवा Packagist पर प्रकाशित करें।)

---

## अंतर्निहित एल्गोरिदम और पहचानकर्ता

### सममित एन्क्रिप्शन (`SymmetricCipherInterface`)

| पहचानकर्ता (`getIdentifier`) | क्लास | कुंजी की लंबाई | टिप्पणियाँ |
|------------------------------|-------|------------|--------|
| `aes-256-gcm` | `Aes256GcmEncryptor` | 32 बाइट | AEAD; नए सिस्टम के लिए अनुशंसित डिफ़ॉल्ट |
| `sodium-xchacha20` | `SodiumXChaCha20Encryptor` | 32 बाइट | `ext-sodium` आवश्यक |
| `aes-256-cbc-hmac` | `OpenSslAes256CbcEncryptor` | 32 बाइट | पुरानी संगतता के लिए CBC + HMAC |
| `sm4-cbc` | `Sm4CbcEncryptor` | 16 बाइट | SM4-CBC (OpenSSL SM4) |
| `zuc-128` | `ZucEncryptor` | 16 बाइट | ZUC-128 स्ट्रीम सिफ़र |

### असममित एन्क्रिप्शन (`AsymmetricCipherInterface`)

| पहचानकर्ता | क्लास | टिप्पणियाँ |
|------------|-------|--------|
| `sm2` | `Sm2AsymmetricCipher` | SM2; कुंजियाँ और सिफ़रटेक्स्ट हेक्स में; `ext-gmp` आवश्यक |

आप स्टैटिक फ़साड `Sm2EncryptionService` का भी उपयोग कर सकते हैं; इसका व्यवहार `Sm2AsymmetricCipher` जैसा ही है।

### हैशिंग (`HasherInterface`)

| पहचानकर्ता | क्लास | आउटपुट की लंबाई |
|------------|-------|-----------------|
| `sha256` | `Sha256Hasher` | 32 बाइट |
| `sm3` | `Sm3Hasher` | 32 बाइट |

### कुंजी व्युत्पत्ति

| पहचानकर्ता | क्लास | कॉन्ट्रैक्ट | टिप्पणियाँ |
|------------|-------|----------|--------|
| `hkdf-sha256` | `HkdfSha256` | `KeyDerivationInterface` | RFC 5869: IKM + salt + info |
| `pbkdf2-sha256` | `Pbkdf2Sha256` | `PasswordBasedKdfInterface` | पासवर्ड + salt + पुनरावृत्तियाँ (कंस्ट्रक्टर) |

सिफ़रटेक्स्ट और डाइजेस्ट सामान्यतः बाइनरी होते हैं; JSON/टेक्स्ट भंडारण के लिए स्वयं `base64_encode` / `base64_decode` लगाएँ।

---

## उपयोग

### 1. सममित एन्क्रिप्शन: एकल एल्गोरिदम और रजिस्ट्री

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

मास्टर-कुंजी फ़ैक्टरी: `EncryptionManagerFactory::fromMasterKey($masterKey32, 'aes-256-gcm')` हर एल्गोरिदम की उप-कुंजी व्युत्पन्न करती है और **aes-256-gcm**, **aes-256-cbc-hmac**, **sm4-cbc**, **zuc-128** तथा **sodium-xchacha20** (यदि ext-sodium उपलब्ध हो) को एक साथ रजिस्टर करती है। व्युत्पत्ति डिफ़ॉल्ट रूप से `'v1'` का उपयोग करती है; सुधरे हुए HMAC तर्क क्रम के लिए तीसरे तर्क के रूप में `'v2'` दें (दोनों एक-दूसरे को पढ़ नहीं सकते — §8 देखें)।

### 2. असममित एन्क्रिप्शन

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

### 3. हैशिंग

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

### 4. कुंजी व्युत्पत्ति (HKDF / PBKDF2)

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

### 5. चीनी राष्ट्रीय एल्गोरिदम (SM3 / SM4 / ZUC / SM2)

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

SM1, SM7, SM9: `UnavailableNationalAlgorithms::sm1()` और इसी तरह के तरीके `UnsupportedNationalAlgorithmException` फेंकते हैं।

### 6. कस्टम प्लगइन

- सममित: `EncryptorInterface` (`SymmetricCipherInterface`) लागू करें, `EncryptorRegistry` में रजिस्टर करें।
- असममित: `AsymmetricCipherInterface` लागू करें, `AsymmetricCipherRegistry` में रजिस्टर करें।
- हैशिंग: `HasherInterface` लागू करें, `HasherRegistry` में रजिस्टर करें।
- KDF: `KeyDerivationInterface` या `PasswordBasedKdfInterface` लागू करें, संबंधित `Registry` में रजिस्टर करें।

### 7. अपवाद

विफलताएँ `Erikwang2013\Encryption\Exception\EncryptionException` फेंकती हैं; अनुपलब्ध राष्ट्रीय एल्गोरिदम के लिए `UnsupportedNationalAlgorithmException` होता है। अनुप्रयोग कोड में इन्हें कैच करके लॉग करें; क्लाइंट को विवरण न लीक करें।

### 8. कुंजी-व्युत्पत्ति योजना v1 → v2 (वैकल्पिक माइग्रेशन)

**क्या गलत था।** प्रति-एल्गोरिदम सबकी और `aes-256-cbc-hmac`, `sm4-cbc` तथा `zuc-128` की MAC कुंजियाँ व्युत्पन्न करते समय `hash_hmac($algo, $data, $key)` को स्थिर उपयोग-लेबल HMAC **कुंजी** के रूप में और गुप्त सामग्री को **संदेश** के रूप में दिया जा रहा था — दोनों तर्क आपस में बदले हुए थे। HMAC की कुंजी गुप्त सामग्री ही होनी चाहिए।

**यह शोषणीय क्यों नहीं है।** उपयोग-लेबल एक सार्वजनिक स्थिरांक है और गुप्त सामग्री अब भी HMAC में जाती है; मास्टर कुंजी (या सिफ़र कुंजी) के बिना हमलावर न कुछ व्युत्पन्न कर सकता है, न कुछ जाली बना सकता है। केवल तर्कों का क्रम गलत था, व्युत्पत्ति की मज़बूती नहीं।

**कैसे स्विच करें।** तीसरे तर्क के रूप में `'v2'` दें। इसे छोड़ देने पर आज का व्यवहार बाइट-दर-बाइट वैसा ही रहता है, इसलिए मौजूदा हर कॉल साइट अपरिवर्तित रहती है:

```php
$v1 = EncryptionManagerFactory::fromMasterKey($master);                       // default: unchanged behaviour
$v2 = EncryptionManagerFactory::fromMasterKey($master, 'aes-256-gcm', 'v2');  // corrected HMAC order
```

MAC-आधारित हर एन्क्रिप्टर वही स्विच अंतिम वैकल्पिक तर्क के रूप में लेता है — `new Sm4CbcEncryptor($sm4Key, macDerivation: 'v2')`। अज्ञात स्कीम नाम चुपचाप v1 पर लौटने के बजाय `EncryptionException` फेंकता है।

**माइग्रेशन।** v1 और v2 *अलग* सबकी और MAC कुंजियाँ व्युत्पन्न करते हैं, इसलिए वे परस्पर विनिमेय नहीं हैं: v2 मैनेजर v1 सिफ़रटेक्स्ट को डिक्रिप्ट नहीं कर सकता और v1 मैनेजर v2 सिफ़रटेक्स्ट को नहीं (MAC / प्रमाणीकरण विफलता)। स्कीम का कोई ऑन-वायर मार्कर नहीं है — दोनों एक ही `v2` पेलोड प्रीफ़िक्स लिखते हैं — इसलिए माइग्रेशन के दौरान गलत स्कीम से पढ़ना छेड़छाड़ किए गए सिफ़रटेक्स्ट से अलग नहीं पहचाना जा सकता: दोनों MAC विफलता के रूप में सामने आते हैं। माइग्रेशन के दौरान हर पढ़ने पर इस्तेमाल हुई स्कीम लॉग करें, और ऐसी विफलताओं पर भ्रष्टाचार मानने से पहले स्कीम की असंगति की आशा रखें। दोनों मैनेजर एक ही मास्टर कुंजी से बनाएँ और पहले पढ़ें, फिर लिखें:

```php
$v1 = EncryptionManagerFactory::fromMasterKey($master);                       // read legacy data
$v2 = EncryptionManagerFactory::fromMasterKey($master, 'aes-256-gcm', 'v2');  // write new data
$plain = $v1->decrypt($legacyBlob, 'aes-256-cbc-hmac');                       // 1. decrypt with v1
$blob  = $v2->encrypt($plain, 'aes-256-cbc-hmac');                            // 2. re-encrypt with v2
```

संग्रहीत डेटा (सत्र और टोकन सहित) दोबारा एन्क्रिप्ट करें और v1 सिफ़रटेक्स्ट शेष न रहने पर v1 मैनेजर को हटा दें। मास्टर कुंजी स्वयं नहीं बदलती: व्युत्पत्ति योजना बदलना कुंजी रोटेशन नहीं है।

**पेलोड प्रीफ़िक्स से असंबंधित।** `v2 | IV | MAC | ciphertext` पेलोड संरचना का `v2` *सिफ़रटेक्स्ट फ़ॉर्मैट* संस्करण है (इसका MAC एल्गोरिदम नाम को भी कवर करता है), यह व्युत्पत्ति योजना नहीं — दोनों व्युत्पत्ति योजनाएँ पेलोड `v2` लिखती हैं, और पुराने `v1` ब्लॉब पढ़े जा सकते हैं। प्रीफ़िक्स का नाम न बदलें।

---

## परियोजना संरचना

```text
encryption/
├── src/
│   ├── Contract/                    क्षमता इंटरफ़ेस — सार्वजनिक कॉन्ट्रैक्ट:
│   │                                SymmetricCipherInterface (उपनाम EncryptorInterface),
│   │                                AsymmetricCipherInterface, HasherInterface,
│   │                                KeyDerivationInterface, PasswordBasedKdfInterface
│   ├── Encryptor/                   Aes256GcmEncryptor, OpenSslAes256CbcEncryptor,
│   │                                SodiumXChaCha20Encryptor
│   ├── Asymmetric/                  Sm2AsymmetricCipher
│   ├── Hash/                        Sha256Hasher
│   ├── Kdf/                         HkdfSha256, Pbkdf2Sha256
│   ├── Guomi/                       Sm2EncryptionService, Sm3Hasher, Sm4CbcEncryptor,
│   │                                ZucEncryptor, UnavailableNationalAlgorithms
│   │   └── Internal/ZucEngine.php   ZUC कीस्ट्रीम इंजन
│   ├── Internal/                    EncryptThenMacBlob ट्रेट (साझा encrypt-then-MAC)
│   ├── Exception/                   EncryptionException,
│   │                                UnsupportedNationalAlgorithmException
│   ├── AbstractRegistry.php         पहचानकर्ता → कार्यान्वयन स्टोर, सभी रजिस्ट्रियों द्वारा साझा
│   ├── AbstractManager.php          shared manager base: registry + default identifier
│   ├── EncryptorRegistry.php        AsymmetricCipherRegistry.php, HasherRegistry.php,
│   │                                KeyDerivationRegistry.php, PasswordBasedKdfRegistry.php
│   ├── EncryptionManager.php        AsymmetricCryptoManager.php, HashingManager.php,
│   │                                KeyDerivationManager.php, PasswordBasedKdfManager.php
│   ├── EncryptionManagerFactory.php मास्टर कुंजी → प्रति-एल्गोरिदम उपकुंजियाँ → रजिस्ट्री
│   └── Mascot.php                   वैकल्पिक मास्कॉट API (SVG / ASCII); क्रिप्टो कोड इसे कभी नहीं बुलाता
├── tests/                           PHPUnit सूट: कॉन्ट्रैक्ट, रजिस्ट्री, मैनेजर और
│                                    एल्गोरिदम परीक्षण तथा TestCase हेल्पर
├── docs/                            मास्कॉट और डिज़ाइन आरेख
│   ├── mascot.svg                   प्रोजेक्ट मास्कॉट (Locky)
│   ├── architecture-design.svg      「आर्किटेक्चर का अवलोकन」 में एम्बेडेड
│   ├── functional-design.svg        「कार्यात्मक डिज़ाइन」 में एम्बेडेड
│   ├── lifecycle.svg                「अनुरोध जीवनचक्र」 में एम्बेडेड
│   └── i18n/                        यह README 12 और भाषाओं में, हर एक में
│   │                                आरेखों की स्थानीयकृत प्रतियाँ (+ labels/*.json)
├── examples/plain-php/              चलाने योग्य वनीला-PHP एकीकरण (बूटस्ट्रैप + डेमो)
├── scripts/i18n-build-svg.php       लेबल शब्दकोशों से docs/i18n/<lang>/*.svg बनाता है
├── .github/workflows/tests.yml      CI में PHP 8.0–8.6 पर phpunit (gmp + sodium)
├── composer.json                    psr-4 ऑटोलोड, PHP ^8.0, phpunit डेव निर्भरता
├── phpunit.xml.dist
├── SECURITY.md                      भेद्यता प्रकटीकरण नीति
└── README.md  README.zh-CN.md
```

| पथ | उद्देश्य |
|------|---------|
| `src/Contract/` | क्षमता इंटरफ़ेस (`EncryptorInterface`, `HasherInterface`, …) |
| `src/Encryptor/`, `src/Asymmetric/`, `src/Hash/`, `src/Kdf/` | एल्गोरिदम इम्प्लीमेंटेशन |
| `src/Guomi/` | चीनी राष्ट्रीय क्रिप्टो और `UnavailableNationalAlgorithms` |
| `src/Internal/` | `EncryptThenMacBlob` — CBC / SM4 / ZUC द्वारा साझा किया गया encrypt-then-MAC |
| `src/Exception/` | `EncryptionException`, आदि |
| `*Registry.php`, `*Manager.php`, `EncryptionManagerFactory.php` | रजिस्ट्री, फ़साड, मास्टर-कुंजी फ़ैक्टरी |
| `docs/*.svg` | इस README में एम्बेड किए गए शुभंकर और डिज़ाइन आरेख |

नेमस्पेस उपसर्ग: `Erikwang2013\Encryption\`, Composer `psr-4` के अनुरूप।

---

## अक्सर पूछे जाने वाले प्रश्न

**Composer PHP संस्करण का मेल न होने की सूचना देता है**

यह पैकेज `php ^8.0` चाहता है। यदि ऐप अभी भी PHP 8.0 या उससे नीचे चल रहा है, तो PHP अपग्रेड करें या इस पैकेज का उपयोग न करें।

**`sodium-xchacha20` उपलब्ध नहीं है**

`sodium` एक्सटेंशन (`ext-sodium`) इंस्टॉल करके सक्षम करें। इसके बिना `EncryptionManagerFactory::fromMasterKey(..., 'sodium-xchacha20')` विफल हो जाता है; इसके बजाय `aes-256-gcm` उपयोग करें।

**SM2 में त्रुटियाँ या कुंजी निर्माण विफल**

**`ext-gmp`** इंस्टॉल करके सक्षम करें। SM2 बड़े पूर्णांकों पर निर्भर है; GMP के बिना व्यवहार की गारंटी नहीं है।

**सिफ़रटेक्स्ट को डेटाबेस / JSON में सहेजना**

बाइनरी कॉलम के लिए `BLOB` का उपयोग करें; यदि टेक्स्ट ही उपयोग करना हो, तो सिफ़रटेक्स्ट और IV को **`base64_encode`** करें, फिर डिक्रिप्शन से पहले **`base64_decode`** करें।

**Laravel के `encrypt()` / `Crypt` से अंतर**

Laravel का API फ़्रेमवर्क सीरियलाइज़ेशन और कुकीज़ के लिए बना है; यह लाइब्रेरी **स्पष्ट एल्गोरिदम ID, अनेक रजिस्ट्री, राष्ट्रीय एल्गोरिदम, HKDF/PBKDF2** आदि के लिए बनी है। दोनों साथ रह सकते हैं—जब तक आप स्वयं प्रारूपों को एक-रूप न करें, कुंजीकरण को मिलाएँ नहीं।

---

## सुरक्षा नोट्स

1. **कुंजियाँ**: उच्च-एन्ट्रॉपी कुंजियों के लिए `random_bytes()` या KMS का उपयोग करें; कच्चे पासवर्ड को कभी AES कुंजी के रूप में उपयोग न करें—पहले **PBKDF2 / Argon2** से खींचें।
2. **एल्गोरिदम**: नए सिस्टम के लिए **AES-256-GCM** या **Sodium** को प्राथमिकता दें; जहाँ आवश्यक हो वहाँ **SM3/SM4/ZUC/SM2** उपयोग करें; उप-कुंजी विस्तार के लिए **HKDF**; **PBKDF2** से पासवर्ड खींचते समय पर्याप्त पुनरावृत्तियाँ और यादृच्छिक साल्ट उपयोग करें।
3. **परिवहन**: संचरण में TLS का उपयोग अब भी करें; यह लाइब्रेरी फ़ील्ड-स्तरीय क्रिप्टो और डाइजेस्ट संभालती है।
4. **माइग्रेशन**: हर एल्गोरिदम संस्करण के लिए `identifier` रिकॉर्ड रखें, ताकि पुराना डेटा डिक्रिप्ट करके दोबारा एन्क्रिप्ट किया जा सके।
5. **कुंजी पृथक्करण**: हर एल्गोरिदम के लिए अलग कुंजी व्युत्पन्न करें (फ़ैक्टरी पहले से ऐसा करती है); एक ही कच्ची कुंजी दो एन्क्रिप्टर को कभी न दें। पुराने `v1` पेलोड किसी एल्गोरिदम से बँधे नहीं हैं — `v2` बाइंडिंग पाने के लिए उन्हें फिर से एन्क्रिप्ट करें।
6. **SM2 साइड चैनल**: SM2 डिक्रिप्शन `pohoc/crypto-sm` का गैर-स्थिर-समय double-and-add बिंदु गुणन उपयोग करता है; उच्च-आश्वासन या साझा होस्ट के लिए HSM या ऑडिटेड SM2 कार्यान्वयन पसंद करें।
7. **कोई भेद्यता मिली?** इसकी सूचना निजी रूप से दें — देखें [`SECURITY.md`](../../../SECURITY.md)।

---

## परीक्षण चलाना

क्लोन करने के बाद:

```bash
composer install
composer test
```

यह `./vendor/bin/phpunit tests/` के बराबर है। यदि आप `phpunit.xml` जोड़ते हैं, तो `composer.json` में `test` स्क्रिप्ट को उसी की ओर इंगित करें।

वर्तमान टेस्ट सूट में **267 टेस्ट / 4635 एसेर्शन** हैं (`ext-gmp` और `ext-sodium` सक्षम, CI की तरह) और यह PHP 8.0–8.6 (PHP 8.5.6 और PHP 8.6.1 सहित) पर पास होता है। `ext-gmp` लोड होने पर GMP-रहित व्यवहार जाँचने वाले 5 टेस्ट स्किप होते हैं; `ext-gmp` न होने पर GMP-आवश्यक SM2 टेस्ट स्किप होते हैं (कुल 9 स्किप)।

---

## समर्थन के लिए धन्यवाद

| WeChat Pay / 微信 | Alipay / 支付宝 |
|:---:|:---:|
| <img src="../../weixinpay.png" alt="WeChat Pay" width="130" height="130" /> | <img src="../../alipay.png" alt="Alipay" width="130" height="130" /> |

---

## लाइसेंस

MIT (`composer.json` में `license` फ़ील्ड देखें)।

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
