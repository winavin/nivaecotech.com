<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $author = User::where('email', 'like', '%admin%')->first() ?? User::first() ?? User::factory()->create([
            'name' => 'Solar Technology Desk',
            'email' => 'tech@nivaecotech.com',
        ]);

        $articles = [
            [
                'title' => 'Maximizing Solar ROI for Commercial & Industrial Facilities in India',
                'category' => 'Rooftop EPC',
                'excerpt' => 'Discover how modern industrial facilities in Maharashtra and Gujarat are achieving up to 30% IRR through turnkey rooftop solar EPC installations and accelerated depreciation benefits.',
                'content' => "## The Economic Revolution in Commercial & Industrial Solar\n\nEnergy expenditures consistently rank among the top operational expenses for manufacturing plants, cold storage units, and corporate campuses across India. With industrial power tariffs ranging between ₹8 to ₹12 per kWh, adopting on-site rooftop solar photovoltaic (PV) generation presents an immediate path toward substantial cost reduction and operational independence.\n\n### Financial Mechanics & IRR Analysis\n\nA typical 500 kWp rooftop solar plant generates roughly 750,000 units (kWh) annually. For an enterprise consuming power at ₹9.50/unit, this yields direct annual electricity bill savings of approximately ₹71 Lakhs.\n\nKey financial advantages include:\n\n* **Payback Period**: Typically 3.2 to 4.0 years depending on grid tariff slabs.\n* **Accelerated Depreciation**: 40% tax depreciation in the first year under Section 32 of the Income Tax Act.\n* **Levelized Cost of Electricity (LCOE)**: As low as ₹2.20 to ₹2.60 per unit over a 25-year asset lifecycle.\n\n> \"Rooftop solar is no longer an environmental novelty; it is a vital balance sheet optimization strategy for modern Indian industry.\"\n\n### Engineering Excellence: Key Components of High Yield\n\n1. **High-Efficiency Bifacial Modules**: Leveraging reflected albedo from industrial roof surfaces to yield an extra 8% to 15% power generation.\n2. **Smart Inverter Technology**: Multi-MPPT inverters with real-time arc-fault detection and DC over-sizing capability.\n3. **Non-Penetrative Mounting Structures**: Marine-grade aluminum and pre-galvanized structures engineered for 150 km/h wind loads with zero roof leakage.\n\n### Conclusion\n\nInvesting in engineering-grade rooftop solar empowers C&I enterprises to hedge against future power tariff hikes while directly achieving carbon reduction goals.",
                'featured_image' => 'https://images.unsplash.com/photo-1509391365360-2e959784a276?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'is_featured' => true,
                'show_on_home' => true,
                'tags' => ['Rooftop Solar', 'C&I Energy', 'IRR Optimization', 'Solar EPC'],
                'reading_time' => 5,
                'views_count' => 1420,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Open Access Solar Parks: Unlocking Clean Energy at Scale',
                'category' => 'Solar Parks',
                'excerpt' => 'A comprehensive guide for heavy power consumers seeking to procure 100% green power from dedicated offsite solar parks under Group Captive and Third-Party Open Access models.',
                'content' => "## Utility-Scale Green Power Procurement for HT Consumers\n\nMany energy-intensive corporations face a common hurdle: limited rooftop surface area relative to massive multi-megawatt power requirements. Open Access solar parks solve this structural challenge by allowing enterprises to procure clean electricity generated offsite and wheeled seamlessly through the state transmission grid.\n\n### Group Captive vs. Third-Party Open Access\n\nUnderstanding the regulatory distinction is essential for optimizing procurement economics:\n\n1. **Group Captive Model**:\n   * Consumers hold a minimum 26% equity stake in the dedicated special purpose vehicle (SPV).\n   * Must consume at least 51% of the aggregate power generated.\n   * **Key Advantage**: 100% exemption from Cross-Subsidy Surcharge (CSS) and Additional Surcharge (AS), yielding maximum savings.\n\n2. **Third-Party Open Access**:\n   * Bilateral PPA signed directly with an independent solar park developer.\n   * No equity investment required from the consumer.\n   * Standard wheeling charges and state DISCOM surcharges apply.\n\n### Land Acquisition and Evacuation Infrastructure\n\nDeveloping a 50 MW solar park demands meticulous site selection, flood-risk assessment, and high-voltage grid substation proximity. Niva Ecotech handles the entire lifecycle—from barren land aggregation and DISCOM bay clearances to 132/220 kV transmission line construction.\n\n### Summary\n\nWith the Ministry of Power's Green Energy Open Access (GEOA) regulations reducing the contracted capacity threshold to 100 kW, open access solar has become accessible to mid-size industrial consumers nationwide.",
                'featured_image' => 'https://images.unsplash.com/photo-1497435334941-8c899ee9e8e9?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'is_featured' => true,
                'show_on_home' => true,
                'tags' => ['Solar Parks', 'Open Access', 'Group Captive', 'Utility Scale'],
                'reading_time' => 6,
                'views_count' => 2180,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Preventive O&M Strategies for 99.5% Solar Plant Uptime and Peak PR',
                'category' => 'O&M Insights',
                'excerpt' => 'Learn how thermal drone thermography, automated cleaning schedules, and IoT string monitoring prevent power degradation and protect lifetime plant profitability.',
                'content' => "## The Critical Role of Asset Management\n\nBuilding a solar plant is only the beginning. The true financial performance of any PV installation is determined across its 25-year operational life through proactive Operations & Maintenance (O&M).\n\nWithout rigorous maintenance protocols, solar installations experience severe losses from soiling (up to 20%), module hotspot degradation, string inverter downtime, and vegetation shading.\n\n### Core Pillars of Modern Solar O&M\n\n* **Thermographic Drone Audits**: Detecting micro-cracks, bypassed diodes, and cell hotspots before catastrophic module failure occurs.\n* **Waterless Robotic Cleaning**: Deploying automated robotic cleaners that clean modules before dawn, preserving precious water resources while maintaining peak module PR.\n* **Predictive Inverter Telemetry**: Real-time cloud SCADA that alerts engineers to impedance deviations, transformer thermals, and DC string mismatches.\n* **Preventive Vegetation & Grounds Control**: Ensuring zero shadow casting across tracker rows.\n\n> \"Every 0.5% gain in plant PR translates into hundreds of megawatt-hours of additional revenue over an installation's operational life.\"\n\n### Case Study: 10 MW Ground Mount Revival\n\nBy implementing Niva Ecotech's specialized diagnostic protocol on an underperforming plant in Solapur, Maharashtra, the plant's average Performance Ratio increased from 74.2% to 81.8% within 45 days, directly boosting investor returns by 14%.",
                'featured_image' => 'https://images.unsplash.com/photo-1508873696983-2df5293cb32b?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'is_featured' => false,
                'show_on_home' => true,
                'tags' => ['O&M', 'Plant Performance', 'Drone Thermography', 'Preventive Maintenance'],
                'reading_time' => 4,
                'views_count' => 890,
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Navigating DISCOM Policies & Subsidy Schemes for Solar in 2026',
                'category' => 'Policy & Regulations',
                'excerpt' => 'A practical walkthrough of state regulatory frameworks, net-metering caps, and policy mechanisms shaping solar adoption across Indian states.',
                'content' => "## The Evolving Regulatory Environment\n\nState Electricity Regulatory Commissions (SERCs) regularly update regulations governing grid interconnection, banking mechanisms, and net metering allocations. Navigating these guidelines is paramount for ensuring seamless commissioning and dispute-free billing.\n\n### Key Regulatory Highlights\n\n1. **Gross vs. Net Metering**: Understanding export credit caps, settlement periods, and unutilized energy surrender tariffs.\n2. **Green Energy Tariff Options**: When direct discom green tariffs make sense versus dedicated onsite PV.\n3. **DISCOM Grid Interconnection Approvals**: The step-by-step CEIG inspection and synchronisation workflow.\n\n### Recommendations for Project Developers\n\nEarly engagement with regional DISCOM sub-stations and thorough power evacuation feasibility studies safeguard against unexpected interconnection delays.",
                'featured_image' => 'https://images.unsplash.com/photo-1466611653911-95081537e5b7?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'is_featured' => false,
                'show_on_home' => false,
                'tags' => ['Policies', 'Net Metering', 'DISCOM Approvals', 'Regulatory Advisory'],
                'reading_time' => 4,
                'views_count' => 670,
                'published_at' => now()->subDays(18),
            ],
            [
                'title' => 'Battery Energy Storage Systems (BESS): Revolutionizing Round-The-Clock Solar',
                'category' => 'Storage & Innovation',
                'excerpt' => 'How utility-scale Lithium-Iron-Phosphate (LFP) batteries and microgrid controllers are delivering peak shaving and round-the-clock clean energy.',
                'content' => "## Beyond Daytime Generation\n\nAs renewable penetration grows across the national grid, matching intermittent solar generation with peak evening demand has emerged as the defining engineering frontier. Battery Energy Storage Systems (BESS) represent the bridge to 24/7 firm renewable dispatch.\n\n### Applications of Solar + Storage\n\n* **Peak Shaving**: Discharging stored low-cost midday solar energy during expensive peak time-of-day (TOD) tariff windows.\n* **Grid Frequency Regulation**: Sub-second battery response stabilizing localized transmission voltage and frequency fluctuations.\n* **Microgrid Resilience**: Providing uninterrupted power for critical industrial processes during grid blackouts without diesel generator reliance.",
                'featured_image' => 'https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'is_featured' => false,
                'show_on_home' => true,
                'tags' => ['BESS', 'Energy Storage', 'Round The Clock', 'LFP Batteries'],
                'reading_time' => 5,
                'views_count' => 1140,
                'published_at' => now()->subDays(24),
            ],
            [
                'title' => 'Structured Project Finance & ESG Debt for Renewable Projects',
                'category' => 'Clean Energy Financing',
                'excerpt' => 'An overview of debt-equity structuring, non-recourse project loans, and green bond issuance for commercial and utility solar portfolios.',
                'content' => "## Financing the Clean Energy Transition\n\nSecuring competitive debt financing with optimal debt service coverage ratios (DSCR) is a critical lever in maximizing equity IRR for solar park projects.\n\n### Key Financing Models\n\n* **CAPEX Model**: 100% asset ownership by the consumer, funded via bank term loans and internal accruals.\n* **OPEX / PPA Model**: Zero upfront capital requirement; solar developer installs and maintains the plant, selling power at a guaranteed discount to grid rates.\n* **Green Term Loans**: Specialized credit lines from financial institutions like IREDA, SIDBI, and multilateral development banks.",
                'featured_image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'status' => 'draft',
                'is_featured' => false,
                'show_on_home' => false,
                'tags' => ['Project Finance', 'Green Bonds', 'ESG', 'CAPEX vs OPEX'],
                'reading_time' => 4,
                'views_count' => 0,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $art) {
            Blog::updateOrCreate(
                ['slug' => Str::slug($art['title'])],
                array_merge($art, ['user_id' => $author->id])
            );
        }
    }
}
