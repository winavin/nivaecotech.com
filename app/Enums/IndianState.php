<?php

namespace App\Enums;

enum IndianState: string
{
    case AndhraPradesh = 'Andhra Pradesh';
    case ArunachalPradesh = 'Arunachal Pradesh';
    case Assam = 'Assam';
    case Bihar = 'Bihar';
    case Chhattisgarh = 'Chhattisgarh';
    case Goa = 'Goa';
    case Gujarat = 'Gujarat';
    case Haryana = 'Haryana';
    case HimachalPradesh = 'Himachal Pradesh';
    case Jharkhand = 'Jharkhand';
    case Karnataka = 'Karnataka';
    case Kerala = 'Kerala';
    case MadhyaPradesh = 'Madhya Pradesh';
    case Maharashtra = 'Maharashtra';
    case Manipur = 'Manipur';
    case Meghalaya = 'Meghalaya';
    case Mizoram = 'Mizoram';
    case Nagaland = 'Nagaland';
    case Odisha = 'Odisha';
    case Punjab = 'Punjab';
    case Rajasthan = 'Rajasthan';
    case Sikkim = 'Sikkim';
    case TamilNadu = 'Tamil Nadu';
    case Telangana = 'Telangana';
    case Tripura = 'Tripura';
    case UttarPradesh = 'Uttar Pradesh';
    case Uttarakhand = 'Uttarakhand';
    case WestBengal = 'West Bengal';

    // Union Territories
    case AndamanNicobar = 'Andaman and Nicobar Islands';
    case Chandigarh = 'Chandigarh';
    case DadraNagarHaveliDamanDiu = 'Dadra and Nagar Haveli and Daman and Diu';
    case Delhi = 'Delhi (NCT)';
    case JammuKashmir = 'Jammu and Kashmir';
    case Ladakh = 'Ladakh';
    case Lakshadweep = 'Lakshadweep';
    case Puducherry = 'Puducherry';

    /**
     * Get label for display.
     */
    public function label(): string
    {
        return $this->value;
    }

    /**
     * Get array of all states and UTs for dropdowns.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->value;
        }

        return $options;
    }
}
