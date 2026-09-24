<?php

namespace Database\Seeders;

use App\Models\ClientBusiness;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\ResponsiveImages\ResponsiveImageGenerator;

class PortfolioProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tempDir = resource_path('temp_images');
        if (! File::isDirectory($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }
        if (! File::isDirectory($tempDir.'/projects/fallbacks')) {
            File::makeDirectory($tempDir.'/projects/fallbacks', 0755, true);
        }
        if (! File::isDirectory($tempDir.'/blogs')) {
            File::makeDirectory($tempDir.'/blogs', 0755, true);
        }
        if (! File::isDirectory($tempDir.'/home')) {
            File::makeDirectory($tempDir.'/home', 0755, true);
        }
        if (! File::isDirectory($tempDir.'/client-logos')) {
            File::makeDirectory($tempDir.'/client-logos', 0755, true);
        }

        // Ensure storage/app/public/assets has about-solar-farm.jpg
        $assetsDir = storage_path('app/public/assets');
        if (! File::isDirectory($assetsDir)) {
            File::makeDirectory($assetsDir, 0755, true);
        }
        $homeAssetSource = File::exists(resource_path('temp_images/home/about-solar-farm.jpg'))
            ? resource_path('temp_images/home/about-solar-farm.jpg')
            : public_path('images/about-solar-farm.jpg');
        $homeAssetDest = $assetsDir.'/about-solar-farm.jpg';
        if (File::exists($homeAssetSource) && ! File::exists($homeAssetDest)) {
            File::copy($homeAssetSource, $homeAssetDest);
        }

        // 1. Stage Solar Park & Rooftop project fallback images into temp_images/projects/fallbacks
        $sourceImages = [
            'portfolio/solar-park-1.jpg',
            'portfolio/solar-park-2.jpg',
            'portfolio/solar-park-3.jpg',
            'about-solar-farm.jpg',
            'solar_park_portfolio_banner.png',
            'solar_park_banner.png',
            'rooftop_solar_banner.png',
            'portfolio/rooftop-solar-1.jpg',
            'portfolio/rooftop-solar-2.jpg',
            'portfolio/rooftop-menon-pistons.jpg',
            'portfolio/rooftop-sanstar.jpg',
            'portfolio/rooftop-menon-pistons-rings.jpg',
            'portfolio/rooftop-veeresha-techno.jpg',
        ];

        foreach ($sourceImages as $imgRel) {
            $source = public_path('images/'.$imgRel);
            $destName = basename($imgRel);
            $dest = $tempDir.'/projects/fallbacks/'.$destName;

            if (File::exists($source) && ! File::exists($dest)) {
                File::copy($source, $dest);
            }
        }

        // 2. Stage client logos into temp_images/client-logos
        $clientLogos = [
            'armee.png', 'vikran.png', 'jmr.png', 'mungi.png', 'epic.png', 'trent.png',
            'menon-pistons.jpg', 'sanstar.jpg', 'menon-pistons-and-rings.jpg', 'castco.jpg',
            'kasturi-foundry.jpg', 'western-coal-india.jpg', 'precision-camshaft-limited.jpg',
            'mayura-steels-private-limited.jpg', 'kie-engineering.jpg', 'seinumero-nirman-private-limited.jpg',
            'finolex-plasson.jpg', 'maks.png', 'shri-power-sp-college.png', 'default.jpg',
            'litens-automotive.jpg', 'kw-polypack.jpg', 'sapre-auto-ancilary.jpg',
            'adm-joinflex-private-limited.jpg', 'deeksha-exports.jpg', 'samudra-electronics-private-limited.jpg',
            'sumit-packaging.jpg', 'ravicam-manufacturing.jpg', 'bajaj-castings.jpg',
            'hotel-ssk-solitaire.jpg', 'siddhivinayak-hospital.jpg', 'jagadeesh-castings.jpg',
            'ravikiran-paper.jpg',
        ];

        foreach ($clientLogos as $logo) {
            $source = public_path('images/clients/'.$logo);
            $dest = $tempDir.'/client-logos/'.$logo;

            if (File::exists($source) && ! File::exists($dest)) {
                File::copy($source, $dest);
            }
        }

        $responsiveGenerator = app(ResponsiveImageGenerator::class);

        $clientAliases = [
            'MENON PISTONS & RINGS' => 'Menon Pistons and Rings',
            'PRECISION CAMSHAFT LIMITED' => 'Precision Camshafts Limited',
            'SHRI POWER- SP COLLEGE' => 'Shri Power - SP College',
            'SEINUMERO NIRMAN PRIVATE LIMITED' => 'Seinumero Nirman',
            'ADM JOINFLEX PRIVATE LIMITED' => 'ADM Joinflex',
            'SAMUDRA ELECTRONICS PRIVATE LIMITED' => 'Samudra Electronics',
            'SAPRE AUTO ANCILARY' => 'Sapre Auto Ancillary',
        ];

        $allClients = ClientBusiness::all();
        $resolveClient = function (string $rawName) use ($allClients, $clientAliases): ?ClientBusiness {
            $normalized = strtoupper(trim($rawName));
            $target = $clientAliases[$normalized] ?? $rawName;

            return $allClients->first(function ($client) use ($target, $normalized) {
                return strcasecmp($client->name, $target) === 0
                    || strcasecmp($client->name, $normalized) === 0;
            });
        };

        // 3. Define Solar Parks
        $solarParks = [
            [
                'title' => 'ARMEE',
                'location' => 'Dhule, Maharashtra',
                'capacity' => '4.00',
                'unit' => 'MW',
                'capacity_kwp' => 4000,
                'logo' => 'armee.png',
                'image' => 'solar-park-1.jpg',
                'extra_images' => ['solar-park-2.jpg', 'solar_park_portfolio_banner.png'],
                'type' => 'Open Access',
                'draft' => true,
            ],
            [
                'title' => 'VIKRAN',
                'location' => 'Solapur, Maharashtra',
                'capacity' => '10.00',
                'unit' => 'MW',
                'capacity_kwp' => 10000,
                'logo' => 'vikran.png',
                'image' => 'solar-park-2.jpg',
                'extra_images' => ['solar-park-3.jpg'],
                'type' => 'Open Access',
                'draft' => true,
            ],
            [
                'title' => 'JMR',
                'location' => 'Kolhapur, Maharashtra',
                'capacity' => '2.50',
                'unit' => 'MW',
                'capacity_kwp' => 2500,
                'logo' => 'jmr.png',
                'image' => 'solar-park-3.jpg',
                'extra_images' => ['3_Solarpark.jpg'],
                'type' => 'Open Access',
                'draft' => true,
            ],
            [
                'title' => 'MUNGI',
                'location' => 'Chakan MIDC, Pune',
                'capacity' => '5.00',
                'unit' => 'MW',
                'capacity_kwp' => 5000,
                'logo' => 'mungi.png',
                'image' => '3_Solarpark.jpg',
                'extra_images' => ['4_SolarPark-banner.jpg'],
                'type' => 'Open Access',
                'draft' => true,
            ],
            [
                'title' => 'EPIC',
                'location' => 'Satara, Maharashtra',
                'capacity' => '3.00',
                'unit' => 'MW',
                'capacity_kwp' => 3000,
                'logo' => 'epic.png',
                'image' => '4_SolarPark-banner.jpg',
                'extra_images' => ['solar-park-1.jpg'],
                'type' => 'Open Access',
                'draft' => false,
            ],
            [
                'title' => 'TRENT',
                'location' => 'Pune / Mumbai, Maharashtra',
                'capacity' => '6.50',
                'unit' => 'MW',
                'capacity_kwp' => 6500,
                'logo' => 'trent.png',
                'image' => 'solar_park_portfolio_banner.png',
                'extra_images' => ['about-solar-farm.jpg'],
                'type' => 'Open Access',
                'draft' => false,
            ],
            [
                'title' => 'MENON PISTONS',
                'location' => 'Shiroli MIDC, Kolhapur',
                'capacity' => '4.00',
                'unit' => 'MW',
                'capacity_kwp' => 4000,
                'logo' => 'menon-pistons.jpg',
                'image' => 'solar-park-1.jpg',
                'extra_images' => ['rooftop-menon-pistons.jpg', 'solar-park-3.jpg'],
                'type' => 'Utility Scale',
                'draft' => false,
                'featured' => true,
            ],
            [
                'title' => 'SANSTAR',
                'location' => 'Shirpur, Dhule',
                'capacity' => '3.50',
                'unit' => 'MW',
                'capacity_kwp' => 3500,
                'logo' => 'sanstar.jpg',
                'image' => 'solar-park-2.jpg',
                'extra_images' => ['rooftop-sanstar.jpg'],
                'type' => 'Open Access',
                'draft' => false,
                'featured' => true,
            ],
            [
                'title' => 'MENON PISTONS & RINGS',
                'location' => 'Toap Sambhapur',
                'capacity' => '3.00',
                'unit' => 'MW',
                'capacity_kwp' => 3000,
                'logo' => 'menon-pistons-and-rings.jpg',
                'image' => 'solar-park-3.jpg',
                'extra_images' => ['rooftop-menon-pistons-rings.jpg'],
                'type' => 'Utility Scale',
                'draft' => false,
                'featured' => true,
            ],
            [
                'title' => 'CASTCO',
                'location' => 'Toap Sambhapur',
                'capacity' => '2.80',
                'unit' => 'MW',
                'capacity_kwp' => 2800,
                'logo' => 'castco.jpg',
                'image' => '3_Solarpark.jpg',
                'extra_images' => ['solar-park-1.jpg'],
                'type' => 'Utility Scale',
                'draft' => false,
                'featured' => true,
            ],
            [
                'title' => 'KASTURI FOUNDRY',
                'location' => 'Kagal MIDC',
                'capacity' => '2.80',
                'unit' => 'MW',
                'capacity_kwp' => 2800,
                'logo' => 'kasturi-foundry.jpg',
                'image' => 'solar_park_portfolio_banner.png',
                'extra_images' => ['solar-park-2.jpg'],
                'type' => 'Utility Scale',
                'draft' => false,
            ],
            [
                'title' => 'WESTERN COAL INDIA',
                'location' => 'Chhindwara, MP',
                'capacity' => '21.00',
                'unit' => 'MW',
                'capacity_kwp' => 21000,
                'logo' => 'western-coal-india.jpg',
                'image' => 'solar-park-1.jpg',
                'extra_images' => ['about-solar-farm.jpg', '4_SolarPark-banner.jpg'],
                'type' => 'Utility Scale',
                'draft' => true, // WCL
            ],
            [
                'title' => 'PRECISION CAMSHAFT',
                'location' => 'Solapur MIDC',
                'capacity' => '15.00',
                'unit' => 'MW',
                'capacity_kwp' => 15000,
                'logo' => 'precision-camshaft-limited.jpg',
                'image' => 'solar-park-2.jpg',
                'extra_images' => ['solar-park-3.jpg'],
                'type' => 'Utility Scale',
                'draft' => false,
            ],
            [
                'title' => 'MAYURA STEELS',
                'location' => 'Shiroli MIDC, Kolhapur',
                'capacity' => '1.50',
                'unit' => 'MW',
                'capacity_kwp' => 1500,
                'logo' => 'mayura-steels-private-limited.jpg',
                'image' => 'solar-park-3.jpg',
                'extra_images' => ['solar_park_banner.png'],
                'type' => 'Utility Scale',
                'draft' => false,
            ],
            [
                'title' => 'KIE ENGINEERING',
                'location' => 'Solapur',
                'capacity' => '1.50',
                'unit' => 'MW',
                'capacity_kwp' => 1500,
                'logo' => 'kie-engineering.jpg',
                'image' => '4_SolarPark-banner.jpg',
                'extra_images' => ['3_Solarpark.jpg'],
                'type' => 'Utility Scale',
                'draft' => false,
            ],
            [
                'title' => 'SEINUMERO NIRMAN',
                'location' => 'Khed Shivapur, Pune',
                'capacity' => '5.00',
                'unit' => 'MW',
                'capacity_kwp' => 5000,
                'logo' => 'seinumero-nirman-private-limited.jpg',
                'image' => 'solar_park_banner.png',
                'extra_images' => ['solar-park-1.jpg'],
                'type' => 'Utility Scale',
                'draft' => false,
            ],
            [
                'title' => 'FINOLEX PLASSON',
                'location' => 'Urse, Pune',
                'capacity' => '4.50',
                'unit' => 'MW',
                'capacity_kwp' => 4500,
                'logo' => 'finolex-plasson.jpg',
                'image' => 'about-solar-farm.jpg',
                'extra_images' => ['solar-park-2.jpg'],
                'type' => 'Open Access',
                'draft' => false,
            ],
        ];

        foreach ($solarParks as $index => $sp) {
            $code = sprintf('PRJ-PARK-%03d', $index + 1);
            $slug = Str::slug($sp['title'].'-solar-park');
            $matchedClient = $resolveClient($sp['title']);

            $project = Project::updateOrCreate(
                ['code' => $code],
                [
                    'client_business_id' => $matchedClient?->id,
                    'name' => $sp['title'],
                    'slug' => $slug,
                    'type' => 'capex',
                    'system_type' => 'solar_park',
                    'execution_type' => $sp['type'],
                    'client_name' => $sp['title'],
                    'location' => $sp['location'],
                    'capacity_kwp' => $sp['capacity_kwp'],
                    'capacity_display' => $sp['capacity'].' '.$sp['unit'],
                    'unit' => $sp['unit'],
                    'status' => 'completed',
                    'publish_status' => $sp['draft'] ? 'draft' : 'published',
                    'is_featured' => ! empty($sp['featured']),
                    'sort_order' => $index + 1,
                    'client_logo' => $sp['logo'],
                    'banner_image' => $sp['image'],
                    'description' => "Landmark commissioned {$sp['type']} solar power park executed for {$sp['title']} in {$sp['location']}.",
                ]
            );

            $imageFile = File::exists($tempDir.'/projects/fallbacks/'.$sp['image'])
                ? $tempDir.'/projects/fallbacks/'.$sp['image']
                : (File::exists($tempDir.'/home/'.$sp['image'])
                    ? $tempDir.'/home/'.$sp['image']
                    : $tempDir.'/'.$sp['image']);

            // Attach original project images if available in projects folder, otherwise fallback to placeholders
            $projectImagesDir = $tempDir.'/projects/'.$sp['title'];
            if (File::isDirectory($projectImagesDir)) {
                $projectImages = collect(File::files($projectImagesDir))
                    ->sortBy(function ($file) {
                        return (int) pathinfo($file->getFilename(), PATHINFO_FILENAME);
                    });

                if ($projectImages->isNotEmpty()) {
                    $project->clearMediaCollection('images');

                    foreach ($projectImages as $file) {
                        $media = $project->addMedia($file->getPathname())
                            ->preservingOriginal()
                            ->withResponsiveImages()
                            ->toMediaCollection('images');

                        $responsiveGenerator->generateResponsiveImages($media);
                    }
                }
            } elseif ($project->getMedia('images')->isEmpty() && File::exists($imageFile)) {
                $project->addMedia($imageFile)
                    ->preservingOriginal()
                    ->withResponsiveImages()
                    ->toMediaCollection('images');

                // Attach multiple images if available
                if (! empty($sp['extra_images'])) {
                    foreach ($sp['extra_images'] as $extra) {
                        $extraFile = File::exists($tempDir.'/projects/fallbacks/'.$extra)
                            ? $tempDir.'/projects/fallbacks/'.$extra
                            : (File::exists($tempDir.'/home/'.$extra)
                                ? $tempDir.'/home/'.$extra
                                : $tempDir.'/'.$extra);
                        if (File::exists($extraFile)) {
                            $project->addMedia($extraFile)
                                ->preservingOriginal()
                                ->withResponsiveImages()
                                ->toMediaCollection('images');
                        }
                    }
                }
            }

            // Attach client logo if not already attached
            $logoFile = File::exists($tempDir.'/client-logos/'.$sp['logo'])
                ? $tempDir.'/client-logos/'.$sp['logo']
                : $tempDir.'/'.$sp['logo'];
            if ($project->getMedia('logo')->isEmpty() && File::exists($logoFile)) {
                $project->addMedia($logoFile)
                    ->preservingOriginal()
                    ->toMediaCollection('logo');
            }
        }

        // 4. Define Rooftop Installations
        $rooftopImagesCycle = [
            'rooftop-solar-1.jpg',
            'rooftop-solar-2.jpg',
            'rooftop-menon-pistons.jpg',
            'rooftop-sanstar.jpg',
            'rooftop-menon-pistons-rings.jpg',
            '5_Rooftop.jpg',
            'rooftop_solar_banner.png',
            'rooftop-veeresha-techno.jpg',
        ];

        $rooftopProjects = [
            ['name' => 'MAKS', 'location' => 'PUNE, MAHARASHTRA', 'capacity' => '350 kWh', 'logo' => 'maks.png'],
            ['name' => 'SHRI POWER- SP COLLEGE', 'location' => 'PUNE, MAHARASHTRA', 'capacity' => '120 kWh', 'logo' => 'shri-power-sp-college.png'],
            ['name' => 'SEINUMERO NIRMAN PRIVATE LIMITED', 'location' => 'KHED SHIVAPUR, PUNE', 'capacity' => '0.91 MW', 'logo' => 'seinumero-nirman-private-limited.jpg'],
            ['name' => 'MAHALAXMI METALS', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '0.80 MW', 'logo' => 'default.jpg'],
            ['name' => 'PADMAVATI ENGINEERING', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '72 kWh', 'logo' => 'default.jpg'],
            ['name' => 'HEMDEEP ENTERPRISES', 'location' => 'MIRAJ MIDC', 'capacity' => '70 kWh', 'logo' => 'default.jpg'],
            ['name' => 'RONAK TEXTILES', 'location' => 'HATKANANGALE, KOLHAPUR', 'capacity' => '70 kWh', 'logo' => 'default.jpg'],
            ['name' => 'PRADIP YADAV', 'location' => 'KARAD', 'capacity' => '7 kWh', 'logo' => 'default.jpg'],
            ['name' => 'SUPER AUTO INDIA LIMITED', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '0.60 MW', 'logo' => 'default.jpg'],
            ['name' => 'ASHAPURA METALLICS', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '60 kWh', 'logo' => 'default.jpg'],
            ['name' => 'HOTEL MAHENDRA', 'location' => 'GOTE, KARAD', 'capacity' => '60 kWh', 'logo' => 'default.jpg'],
            ['name' => 'LITENS AUTOMOTIVE', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '60 kWh', 'logo' => 'litens-automotive.jpg'],
            ['name' => 'SHRI GANESH ENGINEERING WORKS', 'location' => 'CHAKAN MIDC', 'capacity' => '0.55 MW', 'logo' => 'default.jpg'],
            ['name' => 'MENON PISTONS', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '0.54 MW', 'logo' => 'menon-pistons.jpg'],
            ['name' => 'FINOLEX PLASSON', 'location' => 'URSE, PUNE', 'capacity' => '0.53 MW', 'logo' => 'finolex-plasson.jpg'],
            ['name' => 'NEW SOLID PRINTERS', 'location' => 'MIRAJ MIDC', 'capacity' => '50 kWh', 'logo' => 'default.jpg'],
            ['name' => 'DR SATISH SHINDE', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
            ['name' => 'FATTESINGH JADHAV', 'location' => 'SAIDAPUR', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
            ['name' => 'GRAMPANCHAYAT SAIDAPUR', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
            ['name' => 'JAYANT PATIL', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
            ['name' => 'PD GURAV', 'location' => 'BANWADI, KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
            ['name' => 'RAJENDRA SHINDE', 'location' => 'KESE', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
            ['name' => 'SATISH PATIL', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
            ['name' => 'SAURABH PATIL', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
            ['name' => 'SUBHASHRAO PATIL', 'location' => 'KARAD', 'capacity' => '5 kWh', 'logo' => 'default.jpg'],
            ['name' => 'KW POLYPACK', 'location' => 'SHIRUR MIDC', 'capacity' => '410 kWh', 'logo' => 'kw-polypack.jpg'],
            ['name' => 'SAPRE AUTO ANCILARY', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '360 kWh', 'logo' => 'sapre-auto-ancilary.jpg'],
            ['name' => 'ADM JOINFLEX PRIVATE LIMITED', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '340 kWh', 'logo' => 'adm-joinflex-private-limited.jpg'],
            ['name' => 'KUTWAL FOODS', 'location' => 'SHIRUR, PUNE', 'capacity' => '310 kWh', 'logo' => 'default.jpg'],
            ['name' => 'APAL GAON', 'location' => 'BELDARE', 'capacity' => '30 kWh', 'logo' => 'default.jpg'],
            ['name' => 'DR DHANAJAY THORAT', 'location' => 'KARVE', 'capacity' => '3 kWh', 'logo' => 'default.jpg'],
            ['name' => 'DEEKSHA EXPORTS', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '270 kWh', 'logo' => 'deeksha-exports.jpg'],
            ['name' => 'DALVI GROUP', 'location' => 'KARAD', 'capacity' => '240 kWh', 'logo' => 'default.jpg'],
            ['name' => 'KASTURI FOUNDRY', 'location' => 'KAGAL MIDC, KOLHAPUR', 'capacity' => '2.00 MW', 'logo' => 'kasturi-foundry.jpg'],
            ['name' => 'MENON PISTONS AND RINGS', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '2.00 MW', 'logo' => 'menon-pistons-and-rings.jpg'],
            ['name' => 'SAMUDRA ELECTRONICS PRIVATE LIMITED', 'location' => 'BARAMATI MIDC', 'capacity' => '200 kWh', 'logo' => 'samudra-electronics-private-limited.jpg'],
            ['name' => 'UNITY BUILDERS', 'location' => 'SURLI', 'capacity' => '200 kWh', 'logo' => 'default.jpg'],
            ['name' => 'HOTEL ALANKAR', 'location' => 'KARAD', 'capacity' => '20 kWh', 'logo' => 'default.jpg'],
            ['name' => 'SAU. VENUTAI CHAVAN SMARAK TRUST', 'location' => 'KARAD', 'capacity' => '20 kWh', 'logo' => 'default.jpg'],
            ['name' => 'SUMIT PACKAGING', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '170 kWh', 'logo' => 'sumit-packaging.jpg'],
            ['name' => 'RAVICAM MANUFACTURING', 'location' => 'SHIROLI MIDC, KOLHAPUR', 'capacity' => '151 kWh', 'logo' => 'ravicam-manufacturing.jpg'],
            ['name' => 'BAJAJ CASTINGS', 'location' => 'CHAKAN MIDC, PUNE', 'capacity' => '150 kWh', 'logo' => 'bajaj-castings.jpg'],
            ['name' => 'HOTEL SSK SOLITAIRE', 'location' => 'NASHIK', 'capacity' => '150 kWh', 'logo' => 'hotel-ssk-solitaire.jpg'],
            ['name' => 'SIDDHIVINAYAK HOSPITAL', 'location' => 'NASHIK', 'capacity' => '150 kWh', 'logo' => 'siddhivinayak-hospital.jpg'],
            ['name' => 'JAGADEESH CASTINGS', 'location' => 'MIRAJ MIDC', 'capacity' => '120 kWh', 'logo' => 'jagadeesh-castings.jpg'],
            ['name' => 'RAVIKIRAN PAPER', 'location' => 'CHANDGAD, KOLHAPUR', 'capacity' => '1.06 MW', 'logo' => 'ravikiran-paper.jpg'],
            ['name' => 'MICROHONE INDUSTRIES', 'location' => 'KUPWAD, SANGLI', 'capacity' => '100 kWh', 'logo' => 'default.jpg'],
            ['name' => 'TILAK HIGHSCHOOL', 'location' => 'KARAD', 'capacity' => '10 kWh', 'logo' => 'default.jpg'],
            ['name' => 'TRIMURTI PETROLEUM', 'location' => 'VATHAR', 'capacity' => '10 kWh', 'logo' => 'default.jpg'],
        ];

        foreach ($rooftopProjects as $index => $rp) {
            $code = sprintf('PRJ-ROOF-%03d', $index + 1);
            $slug = Str::slug($rp['name'].'-rooftop-solar');

            // Parse capacity into kWp
            $capacityStr = trim($rp['capacity']);
            $capacityKwp = 50.00;
            $unit = 'kWp';
            if (str_contains($capacityStr, 'MWh') || str_contains($capacityStr, 'MW')) {
                $val = (float) str_replace(['MWh', 'MW', ' '], '', $capacityStr);
                $capacityKwp = $val * 1000;
                $unit = 'MW';
            } elseif (str_contains($capacityStr, 'kWh')) {
                $val = (float) str_replace(['kWh', ' '], '', $capacityStr);
                $capacityKwp = $val;
                $unit = 'kWh';
            }

            // Hotel Mahendra is draft as requested
            $isDraft = (strtoupper(trim($rp['name'])) === 'HOTEL MAHENDRA');
            $imgName = $rooftopImagesCycle[$index % count($rooftopImagesCycle)];
            $matchedClient = $resolveClient($rp['name']);

            $project = Project::updateOrCreate(
                ['code' => $code],
                [
                    'client_business_id' => $matchedClient?->id,
                    'name' => $rp['name'],
                    'slug' => $slug,
                    'type' => 'capex',
                    'system_type' => 'rooftop',
                    'execution_type' => 'C&I Rooftops',
                    'client_name' => $rp['name'],
                    'location' => $rp['location'],
                    'capacity_kwp' => $capacityKwp,
                    'capacity_display' => $rp['capacity'],
                    'unit' => $unit,
                    'status' => 'completed',
                    'publish_status' => $isDraft ? 'draft' : 'published',
                    'is_featured' => false,
                    'sort_order' => 100 + $index,
                    'client_logo' => $rp['logo'],
                    'banner_image' => $imgName,
                    'description' => "High-efficiency industrial & commercial rooftop solar photovoltaic installation for {$rp['name']} located in {$rp['location']}.",
                ]
            );

            $imageFile = File::exists($tempDir.'/projects/fallbacks/'.$imgName)
                ? $tempDir.'/projects/fallbacks/'.$imgName
                : (File::exists($tempDir.'/home/'.$imgName)
                    ? $tempDir.'/home/'.$imgName
                    : $tempDir.'/'.$imgName);

            // Attach original project images if available in projects folder, otherwise fallback to placeholders
            $projectImagesDir = $tempDir.'/projects/'.$rp['name'];
            if (File::isDirectory($projectImagesDir)) {
                $projectImages = collect(File::files($projectImagesDir))
                    ->sortBy(function ($file) {
                        return (int) pathinfo($file->getFilename(), PATHINFO_FILENAME);
                    });

                if ($projectImages->isNotEmpty()) {
                    $project->clearMediaCollection('images');

                    foreach ($projectImages as $file) {
                        $media = $project->addMedia($file->getPathname())
                            ->preservingOriginal()
                            ->withResponsiveImages()
                            ->toMediaCollection('images');

                        $responsiveGenerator->generateResponsiveImages($media);
                    }
                }
            } elseif ($project->getMedia('images')->isEmpty() && File::exists($imageFile)) {
                $project->addMedia($imageFile)
                    ->preservingOriginal()
                    ->withResponsiveImages()
                    ->toMediaCollection('images');
            }

            // Attach client logo if not already attached
            $logoFile = File::exists($tempDir.'/client-logos/'.$rp['logo'])
                ? $tempDir.'/client-logos/'.$rp['logo']
                : $tempDir.'/'.$rp['logo'];
            if ($project->getMedia('logo')->isEmpty() && File::exists($logoFile)) {
                $project->addMedia($logoFile)
                    ->preservingOriginal()
                    ->toMediaCollection('logo');
            }
        }

    }
}
