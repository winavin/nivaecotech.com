<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\ResponsiveImages\ResponsiveImageGenerator;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ajayMundada = User::firstOrCreate(
            ['email' => 'ajay.mundada@nivaecotech.com'],
            [
                'name' => 'Ajay Mundada',
                'password' => bcrypt('password'),
            ]
        );

        $ayushAgarwal = User::firstOrCreate(
            ['email' => 'ayush.agarwal@nivaecotech.com'],
            [
                'name' => 'Ayush Agarwal',
                'password' => bcrypt('password'),
            ]
        );

        $articles = [
            // --- 1. Real Blog from .temporory: Maharashtra BESS Policy ---
            [
                'title' => "Maharashtra's New BESS Policy: What Solar Buyers Need to Know in 2026",
                'slug' => 'maharashtras-new-bess-policy-what-solar-buyers-need-to-know-in-2026',
                'user_id' => $ajayMundada->id,
                'category' => 'Policy & Regulations',
                'excerpt' => 'On March 18, 2026, Maharashtra notified a landmark Renewable Energy and Energy Storage Policy making battery storage mandatory for new C&I solar projects above 100 kW. Here is what industrial power consumers must know.',
                'content' => "## Historic Storage Mandate for Maharashtra Solar

On March 18, 2026, the Government of Maharashtra notified the **Maharashtra Renewable Energy and Energy Storage Policy 2025–26 to 2035–36**, replacing the state's 2020 renewable energy framework. The policy runs until March 31, 2036, and targets meeting **65% of Maharashtra's electricity demand from renewable sources by FY 2035–36**, as the state's peak demand climbs toward 30.7 GW.

### The 50% / 2-Hour Storage Mandate

The headline change for solar developers and industrial consumers is a first-of-its-kind storage mandate across India:

* **Applicability**: From **April 1, 2026**, any new rooftop, open access, or captive solar project **above 100 kW** applying for grid connectivity must include battery energy storage systems (BESS).
* **Capacity Requirement**: The BESS capacity must equal at least **50% of the solar capacity**, sized for a minimum duration of **two hours**.
* **Practical Example**: A 200 kW commercial solar plant now requires at least a **100 kW / 200 kWh battery system** installed alongside it.
* **Escalation**: This duration requirement rises to **four hours** for projects commissioned from FY 2030–31 onward.
* **Grandfathering**: Projects commissioned prior to April 1, 2026 are grandfathered and unaffected.

### DISCOM Energy Storage Obligations

On the utility side, DISCOMs (including MSEDCL) face their own **Energy Storage Obligation (ESO)**:

* Procuring storage capacity equal to at least **10% of demand by FY 2035–36**.
* Ensuring at least **85% of stored energy** is sourced from renewable energy annually.

### Financial Incentives & Concessions

To ease adoption and stimulate grid-scale storage, the policy provides tangible financial incentives:

1. **Grid Tariff & Surcharge Waivers**: Storage systems drawing grid power for charging are **100% exempt** from transmission charges, wheeling charges, electricity duty, and cross-subsidy surcharge (CSS), provided the energy is consumed within Maharashtra.
2. **Government Land Leases**: Government land is made available for RE and BESS projects at a nominal annual lease rate for 30 years.
3. **Harit Urja Nidhi Fund**: A dedicated green energy fund supports bulk BESS procurement specifically for MSMEs.
4. **Single-Window Portal**: A unified digital portal streamlines registration and CEIG statutory approvals.

### Key Strategic Takeaway for Industrial Solar Buyers

> \"Maharashtra is the first Indian state to make battery storage a precondition for connecting new commercial and industrial solar projects above 100 kW to the grid.\"

For industrial and commercial consumers planning solar in Maharashtra, the practical directive is clear: **any new project above 100 kW now needs to be designed with battery storage from day one**. Retrofitting battery systems later typically increases capital expenditure by **25% to 35%** due to inverter modifications, civil integration, and revised DISCOM interconnect approvals.",
                'seed_image' => 'maharashtra-bess-policy.jpg',
                'featured_image' => null,
                'status' => 'published',
                'is_featured' => true,
                'show_on_home' => true,
                'tags' => ['BESS', 'Maharashtra Policy', 'Energy Storage', 'MERC', 'Solar Mandate', 'Renewable Energy'],
                'reading_time' => 4,
                'views_count' => 1840,
                'published_at' => now()->subDays(2),
                'meta_title' => "Maharashtra's New BESS Policy 2026: Industrial Solar Mandates",
                'meta_description' => 'Comprehensive guide to Maharashtra Renewable Energy & BESS Policy 2026: mandatory 50% battery storage for C&I solar above 100 kW, exemptions, and DISCOM guidelines.',
            ],

            // --- 2. Real Blog from .temporory: Types of Solar Modules Available in India ---
            [
                'title' => 'Types of Solar Modules Available in the Indian Market',
                'slug' => 'types-of-solar-modules-available-in-the-indian-market',
                'user_id' => $ayushAgarwal->id,
                'category' => 'Solar Technology',
                'excerpt' => 'A comprehensive technical comparison of Polycrystalline, Mono PERC, TOPCon, HJT, and Bifacial PV technologies in 2026 to help developers and C&I consumers choose the right solar panels.',
                'content' => "## Navigating India's Evolving Photovoltaic Landscape

India's solar module market has evolved rapidly from basic polycrystalline panels to today's efficient N-type technologies, giving developers, EPC contractors, and rooftop owners unprecedented choice in cell architecture and thermal yield.

### 1. Polycrystalline Modules (Legacy Technology)

* **Efficiency**: 15% – 17%
* **Temperature Coefficient**: High power loss at high temperatures (~ -0.40%/°C)
* **Market Status**: Largely phased out

Polycrystalline modules, made from multiple silicon fragments melted together, were once the most affordable option across India's initial solar wave. However, their lower efficiency, larger footprint, and higher balance-of-system (BOS) costs make them uncompetitive against modern monocrystalline technologies.

### 2. Monocrystalline & Mono PERC (Current Mainstream Workhorse)

* **Efficiency**: 20.5% – 22.0%
* **Cell Architecture**: Single crystal silicon with rear-side passivation layer (PERC)
* **Market Status**: Deepest manufacturing base, most widespread ALMM listing

Mono PERC (Passivated Emitter Rear Cell) remains the mainstream workhorse of the Indian market in 2026. A rear-side passivation layer reflects unused light back through the silicon wafer for a second absorption chance, elevating efficiency and low-light performance. PERC offers the widest ALMM-listed availability and the lowest per-watt cost, making it the default choice for budget-conscious rooftops.

### 3. TOPCon: The Fast-Growing N-Type Standard

* **Efficiency**: 22.0% – 24.0%
* **Temperature Coefficient**: Superior heat tolerance (~ -0.30%/°C)
* **Market Status**: Exceeding 60% of new domestic manufacturing capacity

TOPCon (Tunnel Oxide Passivated Contact) has overtaken PERC as India's fastest-growing technology. By incorporating an ultra-thin tunnel oxide and heavily doped polycrystalline silicon layer, TOPCon significantly reduces surface recombination losses. TOPCon modules degrade more slowly and perform noticeably better in India's intense summer heat, delivering higher energy yield at a modest 5% to 15% price premium over PERC.

### 4. Heterojunction (HJT): Maximum Yield & Premium Efficiency

* **Efficiency**: 24.0% – 26.0%
* **Degradation**: Lowest first-year and annual degradation rate (< 0.25%/yr)
* **Temperature Coefficient**: Industry-best (~ -0.26%/°C)

HJT sits at the top of the commercial efficiency ladder, combining crystalline and amorphous silicon layers to achieve 24% to 26% efficiency with the lowest heat loss and slowest degradation of any silicon technology. It commands a 25% to 40% capital premium, making it ideal for space-constrained rooftops and high-tariff industrial consumers seeking maximum kWh generation per square meter.

### 5. Bifacial Modules: Harvesting Reflected Albedo

Many Mono PERC, TOPCon, and HJT modules are now built in **bifacial format**. Capturing reflected light (albedo) from roofs, gravel, or reflective ground surfaces provides an **additional 5% to 20% power gain**, increasingly standard on ground-mounted solar parks and elevated rooftop carports.

### Summary Comparison Table

| Technology | Cell Architecture | Typical Efficiency | Temp. Coeff. (Pmax) | Ideal Application |
| :--- | :--- | :--- | :--- | :--- |
| **Polycrystalline** | Multi-Si | 15.0% – 17.0% | -0.40% / °C | Legacy maintenance only |
| **Mono PERC** | P-Type | 20.5% – 22.0% | -0.35% / °C | Budget rooftop C&I |
| **TOPCon** | N-Type | 22.0% – 24.0% | -0.30% / °C | Mainstream C&I & Solar Parks |
| **HJT** | N-Type Hetero | 24.0% – 26.0% | -0.26% / °C | Space-constrained / high-heat sites |

> **Crucial Advice**: Whichever technology you choose, always verify **ALMM (Approved List of Models and Manufacturers)** and **BIS (IS 14286 / IS 61730)** certification before purchase to remain eligible for government subsidies and DISCOM net-metering approvals.",
                'seed_image' => 'solar-module-types.jpg',
                'featured_image' => null,
                'status' => 'published',
                'is_featured' => true,
                'show_on_home' => true,
                'tags' => ['Solar Modules', 'TOPCon', 'Mono PERC', 'HJT', 'Bifacial', 'Solar Tech'],
                'reading_time' => 5,
                'views_count' => 2410,
                'published_at' => now()->subDays(5),
                'meta_title' => 'Types of Solar Modules in India 2026: Mono PERC, TOPCon, HJT',
                'meta_description' => 'Complete guide to solar panel technologies in India: compare Polycrystalline, Mono PERC, TOPCon, and HJT efficiencies, temperature coefficients, and costs.',
            ],

            // --- 3. Real Blog from .temporory: MERC MYT Policy (Strictly in Marathi as requested) ---
            [
                'title' => 'MYT आदेश २०२६ चा औद्योगिक व व्यावसायिक ग्राहकांवर परिणाम',
                'slug' => 'myt-aadesh-2026-cha-audyogik-v-vyavasayik-grahakanvar-parinam',
                'user_id' => $ajayMundada->id,
                'category' => 'धोरण आणि नियम',
                'excerpt' => 'महाराष्ट्र विद्युत नियामक आयोग (MERC) च्या नवीन MYT आदेश २०२६ मुळे औद्योगिक आणि व्यावसायिक सौर ग्राहकांच्या नेट-मीटरिंग, ToD दररचना आणि ग्रिड सपोर्ट चार्जेसवर कसा परिणाम होणार आहे याचे सविस्तर विश्लेषण.',
                'content' => '## महाराष्ट्र विद्युत नियामक आयोग (MERC) – नवीन सौर धोरण २०२५–२०३०

### परिचय

या लेखाचा मुख्य उद्देश म्हणजे महाराष्ट्र शासनाच्या नियामक संस्थांनी सौर ऊर्जेच्या कॅप्टिव्ह (Captive) व रूफटॉप वापराबाबत उद्योग, व्यावसायिक आस्थापना आणि निवासी ग्राहकांसाठी जाहीर केलेल्या अलीकडील धोरणात्मक बदलांबद्दल सविस्तर माहिती देणे आहे.

महाराष्ट्र विद्युत नियामक आयोग (**MERC**) आणि महाराष्ट्र राज्य विद्युत वितरण कंपनी मर्यादित (**MSEDCL**) यांनी हे बदल लागू केले असून, ते नेट-मीटरिंग आणि टाइम-ऑफ-डे (**ToD**) दर यांसारख्या विद्यमान नियामक आराखड्यांवर थेट परिणाम करतात.

> **महत्त्वाचे**: हे बदल केवळ नवीन सौर प्रकल्प उभारणाऱ्यांसाठीच नव्हे, तर **भूतकाळात नेट-मीटरिंग करार केलेल्या सर्व विद्यमान सौर ऊर्जा ग्राहकांनाही लागू आहेत**.

---

### MYT २०२५–२०३० धोरणाचा कालक्रम (Timeline)

1. **जानेवारी २०२५**: MSEDCL ने FY २०२५–३० साठी मल्टी-इयर टॅरिफ (MYT) योजना MERC कडे सादर केली.
2. **३० मार्च २०२५**: अनेक भागधारक सल्लामसलतीनंतर MERC ने अधिकृत MYT आदेश जारी केला.
3. **मार्च नंतर २०२५**: MSEDCL ने आदेशास न्यायालयात आव्हान दिले, ज्यामुळे अंमलबजावणी लांबली.
4. **२५ जून २०२५**: भागधारकांशी सल्लामसलत न करता सुधारित धोरण जारी करण्यात आले.
5. **१ जुलै २०२५**: सौर संघटना व विकासकांनी मुंबई उच्च न्यायालयात याचिका दाखल केली; न्यायालयाने स्थगिती दिली.
6. **३ नोव्हेंबर २०२५**: उच्च न्यायालयाने २५ जूनचा आदेश रद्द केला आणि MERC ला व्यापक सार्वजनिक सल्लामसलतीसह पुनर्विचार करण्यास सांगितले.
7. **१७ नोव्हेंबर २०२५**: MSEDCL ने सर्वोच्च न्यायालयात आव्हान दिले, परंतु सर्वोच्च न्यायालयाने उच्च न्यायालयाचा निर्णय कायम ठेवला.
8. **जानेवारी २०२६**: MSEDCL ने सुधारित MYT याचिका सादर केली आणि महाराष्ट्रातील विविध शहरांमध्ये सार्वजनिक सुनावण्या पार पडल्या.
9. **२५ मार्च २०२६**: MERC ने MSEDCL च्या सर्व ग्राहकांना लागू होणारा अंतिम नवीन MYT आदेश जारी केला.

---

### MSEDCL चा युक्तिवाद काय आहे?

MSEDCL चे असे म्हणणे आहे की रूफटॉप सौर प्रकल्पांच्या वाढत्या लोकप्रियतेमुळे **सकाळी ९ ते संध्याकाळी ५ या वेळेत ग्रिडवरील वीज मागणी लक्षणीयरीत्या घटली आहे**. मात्र, **संध्याकाळी ६ ते रात्री १० या वेळेतील पीक अवर्सची मागणी तेवढीच राहिली आहे**.

या विषम वापरामुळे वीज ग्रिडच्या स्थिरतेवर (Grid Stability) गंभीर ताण येत आहे. त्यामुळे ग्रिड व्यवस्थापन व आर्थिक तोटा भरून काढण्यासाठी हे नवीन दर व नियम लागू करण्यात आले आहेत, ज्याचा थेट परिणाम सौर ग्राहकांच्या नफ्यावर होतो.

---

### नवीन सौर + MYT धोरणातील प्रमुख ३ बदल

#### १. सुधारित ToD (Time of Day) बिलिंग रचना
* **लागू**: १० kW पेक्षा जास्त क्षमतेच्या सर्व व्यावसायिक व औद्योगिक ग्राहकांसाठी अनिवार्य.
* **परिणाम**: दिवसाच्या वेळेनुसार विजेचे दर बदलतात.

##### जुनी ToD रचना वि. नवीन ToD रचना

| झोन | वेळ (नवीन) | वर्णन | दर सवलत / शुल्क | सौर निर्मिती ऑफसेट |
| :--- | :--- | :--- | :--- | :--- |
| **झोन A** | ००:०० ते ०६:०० | रात्रीचे सामान्य तास | सामान्य दर | मर्यादित ऑफसेट |
| **झोन B** | ०६:०० ते ०९:०० | सकाळचे सामान्य तास | सामान्य दर | मर्यादित ऑफसेट |
| **झोन C** | ०९:०० ते १७:०० | सौर निर्मिती तास | सवलतीचा दर | **केवळ झोन C मधील वापर ऑफसेट** |
| **झोन D** | १७:०० ते २४:०० | संध्याकाळचे पीक तास | जादा पीक शुल्क | थेट सौर ऑफसेट नाही |

> **मोठा फटका**: पूर्वी झोन C मध्ये तयार झालेली सौर ऊर्जा झोन A, B व C या तिन्ही झोनमधील वापर ऑफसेट करत असे (~२० तास फायदा). आता नव्या नियमानुसार झोन C मधील ८५% सौर निर्मिती **केवळ झोन C मधील विजेचा वापरच ऑफसेट करू शकते**. परिणामी संध्याकाळच्या पीक अवर्सचे वीज बिल अचानक वाढू शकते.

---

#### २. GSC – ग्रिड सपोर्ट चार्जेस (Grid Support Charges)
१ एप्रिल २०२६ पासून सर्व प्रकारच्या सौर निर्मितीवर ग्रिड सपोर्ट चार्जेस लागू करण्याचे प्रस्तावित आहे:
* **LT ग्राहक**: ₹१.९६ प्रति युनिट
* **HT ग्राहक**: ₹१.४२ प्रति युनिट
* **महत्त्वाचे**: हे शुल्क केवळ ग्रिडवर निर्यात केलेल्या युनिट्सवर नव्हे, तर **प्रकल्पात एकूण तयार झालेल्या सर्व युनिट्सवर आकारले जाणार आहे**.

**आर्थिक परिणाम**: यामुळे सौर विजेचा प्रभावी दर वाढेल, मासिक वीज बिलातील प्रत्यक्ष बचत कमी होईल आणि प्रकल्पाच्या भांडवली खर्चाचा परतावा कालावधी (Payback Period) वाढेल.

---

#### ३. वार्षिक बँकिंगऐवजी मासिक बँकिंग
* **जुने धोरण**: उन्हाळ्यात तयार झालेले अतिरिक्त सौर युनिट्स वर्षअखेरपर्यंत (३१ मार्च) बँकेत शिल्लक राहून पावसाळ्यात किंवा हिवाळ्यात वापरता येत होते.
* **नवीन धोरण**: महिन्यातील अतिरिक्त युनिट्स पुढील महिन्यासाठी पुढे नेता येणार नाहीत. प्रत्येक महिन्याच्या शेवटी पूर्व-निर्धारित अल्प दराने अनिवार्य सेटलमेंट होईल.

| मुद्दा | जुनी पद्धत (वार्षिक बँकिंग) | नवीन पद्धत (मासिक बँकिंग) |
| :--- | :--- | :--- |
| **शिल्लक युनिट्स पुढे नेणे** | ३१ मार्चपर्यंत परवानगी होती | परवानगी नाही |
| **सेटलमेंट वारंवारता** | वर्षातून एकदा (१ एप्रिल) | दर महिन्याला |
| **हंगामी समायोजन** | शक्य (उन्हाळ्यातील बचत पावसाळ्यात) | अशक्य |
| **सौर आर्थिक लाभ** | सर्वाधिक | लक्षणीयरीत्या कमी |

---

### ग्राहकांनी पुढे काय करावे? – संभाव्य तांत्रिक उपाय

1. **बॅटरी एनर्जी स्टोरेज सिस्टीम (BESS)**: दिवसा निर्माण झालेली अतिरिक्त सौर ऊर्जा बॅटरीमध्ये साठवून संध्याकाळी ५ ते रात्री १० या महागड्या पीक वेळेत (Zone D) वापरणे.
2. **ऊर्जा वापर वेळापत्रकाचे पुनर्रचना (Load Shifting)**: जास्त वीज लागणाऱ्या औद्योगिक मशनरी व उत्पादन प्रक्रिया सकाळी ९ ते दुपारी ५ या सौर तासांमध्ये स्थलांतरित करणे.
3. **कॅप्टिव्ह जनरेशन ऑप्टिमायझेशन**: एकूण वीज वापराचे प्रोफाइल तपासून सौर प्लांटच्या क्षमतेचे तांत्रिक पुनर्मूल्यांकन करणे.

---

### आमचे वैयक्तिक मत व शिफारस

MSEDCL चा हा नवीन MYT आदेश सौर उद्योगासाठी आणि विशेषतः औद्योगिक ग्राहकांसाठी आव्हानात्मक आहे. वीज वितरण कंपन्या आपल्या आर्थिक नुकसानीचा भार सौर ग्राहकांवर टाकत असल्याची भावना उद्योगात आहे.

सौर ग्राहक संघटनांनी या निर्णयाविरोधात कायदेशीर पर्यायांची तयारी सुरू ठेवली असली, तरी उद्योजकांनी एप्रिल २०२६ नंतर वाढणाऱ्या वीज बिलाची तयारी म्हणून आतापासूनच **बॅटरी स्टोरेज (BESS)** आणि **लोड मॅनेजमेंट स्ट्रॅटेजी** अमलात आणणे शहाणपणाचे ठरेल.

निव्हा इकोटेक (Niva Ecotech) नेहमीच आपल्या औद्योगिक ग्राहकांना योग्य धोरणात्मक सल्ला आणि अत्याधुनिक अभियांत्रिकी तंत्रज्ञान देण्यासाठी कटिबद्ध आहे. अधिक माहितीसाठी व आपल्या प्लांटचे ऑडिट करण्यासाठी आमच्या तांत्रिक प्रतिनिधींशी संपर्क साधा.',
                'seed_image' => 'merc-myt-marathi.jpg',
                'featured_image' => null,
                'status' => 'published',
                'is_featured' => true,
                'show_on_home' => true,
                'tags' => ['MYT धोरण', 'MERC', 'MSEDCL', 'सौर ऊर्जा', 'ToD बिलिंग', 'GSC चार्जेस', 'महाराष्ट्र सौर'],
                'reading_time' => 6,
                'views_count' => 3120,
                'published_at' => now()->subDays(1),
                'meta_title' => 'MERC नवीन सौर धोरण २०२६: औद्योगिक ग्राहकांवर परिणाम',
            ],
        ];

        $allowedSlugs = array_column($articles, 'slug');

        // Delete any blogs in the database that are not one of the 3 real articles
        Blog::whereNotIn('slug', $allowedSlugs)->get()->each(function (Blog $b) {
            $b->clearMediaCollection('cover');
            $b->delete();
        });

        $responsiveGenerator = app(ResponsiveImageGenerator::class);

        foreach ($articles as $art) {
            $seedImage = $art['seed_image'] ?? null;
            unset($art['seed_image']);

            $slug = $art['slug'] ?? Str::slug($art['title']);
            unset($art['slug']);

            $blog = Blog::updateOrCreate(
                ['slug' => $slug],
                $art
            );

            if ($seedImage) {
                $seedImagePath = database_path('seeders/temp_images/'.$seedImage);
                if (file_exists($seedImagePath)) {
                    // Clear previous media to avoid duplicates upon re-seeding
                    $blog->clearMediaCollection('cover');

                    $media = $blog->addMedia($seedImagePath)
                        ->preservingOriginal()
                        ->withResponsiveImages()
                        ->toMediaCollection('cover');

                    // Synchronously generate responsive image variants during seeding
                    $responsiveGenerator->generateResponsiveImages($media);
                }
            }
        }

        // Cleanup temporary seed images in production, keep them in development
        if (app()->isProduction()) {
            $tempDir = database_path('seeders/temp_images');
            if (File::isDirectory($tempDir)) {
                File::deleteDirectory($tempDir);
            }
        }
    }
}
