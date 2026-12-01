<?php

/*
|--------------------------------------------------------------------------
| Marka / LP Ayarları (TEK KAYNAK)
|--------------------------------------------------------------------------
| Klinik bilgileri, desteklenen diller, form/lead yönlendirmeleri burada.
| Yeni dil eklemek: 'locales' dizisine ekle + lang/{dil} klasörünü oluştur
| + resources/views/livewire/{lp}/{dil}/ view'larını ekle.
*/

return [

    'name' => env('BRAND_NAME', 'Kahraman Ortodonti'),

    // Hekim
    'doctor' => [
        'name'  => 'Yrd. Doç. Dr. Fatih Kahraman',
        'title' => 'Ortodontist',
    ],

    /*  ------------- DİL / LP  ---------------- */
    'locales'        => ['tr'],
    'default_locale' => 'tr',
    'default_lp'     => 'invisalign',

    /*  ------------- İLETİŞİM  ---------------- */
    // Muayene DentMax polikliniklerinde yapılır. LP'de ana iletişim: İstanbul
    'contact' => [
        'phone_text'    => '+90 212 570 00 33',
        'phone_link'    => '+902125700033',
        'whatsapp_text' => '+90 544 375 47 66', // TODO: Hocanın kullanacağı WhatsApp hattı teyit edilecek
        'whatsapp_link' => '+905443754766',
        // WhatsApp butonlarında hazır gelen mesaj
        'whatsapp_message' => 'Merhaba, Invisalign şeffaf plak tedavisi hakkında bilgi almak istiyorum.',
        'email'         => 'info@dentmax.com.tr',
        'address'       => 'Ataköy Towers, B Blok Kat:5 No:74, Bakırköy / İstanbul',
        'maps_link'     => 'https://maps.app.goo.gl/LgoVMbMqEYEEr7aE9',
    ],

    // Muayene yerleri
    'branches' => [
        'istanbul' => [
            'name'          => 'İstanbul',
            'clinic'        => 'DentMax İstanbul Ağız ve Diş Sağlığı Polikliniği',
            'address'       => 'Ataköy Towers, B Blok Kat:5 No:74, Bakırköy / İstanbul',
            'phone_text'    => '+90 212 570 00 33',
            'phone_link'    => '+902125700033',
            'whatsapp_link' => '+905443754766',
            'email'         => 'info@dentmax.com.tr',
            'hours'         => ['Pazartesi – Cumartesi' => '09.00 – 19.30', 'Pazar' => 'Kapalı'],
            'maps_link'     => 'https://maps.app.goo.gl/LgoVMbMqEYEEr7aE9',
        ],
        'balikesir' => [
            'name'          => 'Balıkesir',
            'clinic'        => 'DentMax Balıkesir Ağız ve Diş Sağlığı Polikliniği',
            'address'       => 'DentMax Plaza, Turgutreis Cad. No:116, Karesi / Balıkesir',
            'phone_text'    => '+90 266 246 00 26',
            'phone_link'    => '+902662460026',
            'whatsapp_link' => '+905332467726',
            'email'         => 'info@dentmax.com.tr',
            'hours'         => ['Her gün açık' => '09.00 – 23.00'],
            'maps_link'     => 'https://maps.app.goo.gl/AE2TgwB7XDGreCds7',
        ],
    ],

    // TODO: Kahraman Ortodonti hesapları gelince doldurulacak (boşlar footer'da gizlenir)
    // Google İşletme profili: DentMax İstanbul Bakırköy (yorumlar sekmesi açık gelir).
    // Puan ve yorum sayısı elle güncellenir (son kontrol: 31.10.2026)
    'google_reviews_url'   => 'https://www.google.com/maps/place/DentMax+%C4%B0stanbul+Bak%C4%B1rk%C3%B6y+A%C4%9F%C4%B1z+ve+Di%C5%9F+Sa%C4%9Fl%C4%B1%C4%9F%C4%B1+Poliklini%C4%9Fi/@40.9909912,28.8341186,17z/data=!4m8!3m7!1s0x14cabd246ed9e805:0x939c07d2a717ed21!8m2!3d40.9909912!4d28.8341186!9m1!1b1!16s%2Fg%2F11g0j40y_k?hl=tr',
    'google_rating'        => '5.0',
    'google_reviews_count' => 524,

    'social' => [
        'instagram' => '',
        'facebook'  => '',
        'youtube'   => '',
        'tiktok'    => '',
        'linkedin'  => '',
    ],

    /*  ------------- ÖZELLİKLER  ---------------- */
    'features' => [
        'exit_intent'    => true,  // sayfadan çıkarken randevu formu (Zürih düzeni)
        'lucky_spin'     => (bool) env('FEATURE_LUCKY_SPIN', false), // şans çarkı (bölüm + modal + sağ alt buton) — şimdilik kapalı, kodlar duruyor
        // Atom şablonundan: şans çarkı + kuponlu WA popup + sağ FAB'lar
        // (TR'de sağlık reklamı mevzuatı nedeniyle kapalı)
        'legacy_widgets' => false,
    ],

    // Form KVKK onay linki
    // TODO: Kahraman Ortodonti adına KVKK metni hazırlanınca güncellenecek
    'kvkk_url' => 'https://www.dentmax.com.tr/sayfa/kvkk',

    /*  ------------- TRACKING  ---------------- */
    'gtm_id' => env('GTM_ID'),

    // Google Ads etiketi (gtag) ve dönüşümler
    'google_ads_id'                  => env('GOOGLE_ADS_ID', 'AW-802478007'),
    'google_ads_conversion'          => env('GOOGLE_ADS_CONVERSION', 'AW-802478007/7PjiCN7nmrcdELev0_4C'),          // LP - Ortodonti - Randevu formu (teşekkür sayfası)
    'google_ads_whatsapp_conversion' => env('GOOGLE_ADS_WHATSAPP_CONVERSION', 'AW-802478007/wk7vCOHnmrcdELev0_4C'), // LP - Ortodonti - WhatsApp (tıklama)

    // İkinci Google Ads hesabı (DentMax · aynı sayfada ikisi birlikte çalışır)
    'google_ads_id_2'                  => env('GOOGLE_ADS_ID_2', 'AW-18601048603'),
    'google_ads_conversion_2'          => env('GOOGLE_ADS_CONVERSION_2', 'AW-18601048603/onl3CKuH6sIdEJv01aVF'),          // LP - Form (teşekkür sayfası)
    'google_ads_whatsapp_conversion_2' => env('GOOGLE_ADS_WHATSAPP_CONVERSION_2', 'AW-18601048603/VVWrCKiH6sIdEJv01aVF'), // LP - WhatsApp (tıklama)
    'google_ads_phone_conversion_2'    => env('GOOGLE_ADS_PHONE_CONVERSION_2', 'AW-18601048603/2CJBCKWH6sIdEJv01aVF'),    // Ortodonti LP - Phone (tel: tıklaması)

    // WhatsApp popup'ında gösterilen kupon kodu
    'coupon_code' => 'KAHRAMAN-26',

    /*  ------------- LEAD / FORM GÖNDERİMİ  ---------------- */
    // Form dağıtımı (mail / CRM / WhatsApp) → config/lead.php

];
