<?php
declare(strict_types=1);

namespace OpenTools\BdToolkit;

final class District
{
    private const GROUPS = [
        'Barishal' => ['Barguna', 'Barishal', 'Bhola', 'Jhalokati', 'Patuakhali', 'Pirojpur'],
        'Chattogram' => ['Bandarban', 'Brahmanbaria', 'Chandpur', 'Chattogram', 'Cox’s Bazar',
            'Cumilla', 'Feni', 'Khagrachhari', 'Lakshmipur', 'Noakhali', 'Rangamati'],
        'Dhaka' => ['Dhaka', 'Faridpur', 'Gazipur', 'Gopalganj', 'Kishoreganj', 'Madaripur',
            'Manikganj', 'Munshiganj', 'Narayanganj', 'Narsingdi', 'Rajbari', 'Shariatpur', 'Tangail'],
        'Khulna' => ['Bagerhat', 'Chuadanga', 'Jashore', 'Jhenaidah', 'Khulna',
            'Kushtia', 'Magura', 'Meherpur', 'Narail', 'Satkhira'],
        'Mymensingh' => ['Jamalpur', 'Mymensingh', 'Netrokona', 'Sherpur'],
        'Rajshahi' => ['Bogura', 'Chapainawabganj', 'Joypurhat', 'Naogaon', 'Natore', 'Pabna', 'Rajshahi', 'Sirajganj'],
        'Rangpur' => ['Dinajpur', 'Gaibandha', 'Kurigram', 'Lalmonirhat', 'Nilphamari', 'Panchagarh', 'Rangpur', 'Thakurgaon'],
        'Sylhet' => ['Habiganj', 'Moulvibazar', 'Sunamganj', 'Sylhet'],
    ];

    public static function all(): array
    {
        $names = array_merge(...array_values(self::GROUPS));
        sort($names);
        return $names;
    }

    public static function byDivision(): array
    {
        return self::GROUPS;
    }

    public static function normalize(string $input): ?string
    {
        $key = strtolower(trim(str_replace("'", '’', $input)));
        $key = preg_replace('/\s+city$/', '', $key);
        $aliases = [
            'dacca'=>'Dhaka', 'chittagong'=>'Chattogram', 'barisal'=>'Barishal',
            'comilla'=>'Cumilla', 'jessore'=>'Jashore', 'bogra'=>'Bogura',
            'coxs bazar'=>'Cox’s Bazar', 'netrakona'=>'Netrokona',
        ];
        foreach (self::all() as $name) {
            if (strtolower($name) === $key) {
                return $name;
            }
        }
        return $aliases[$key] ?? null;
    }
}
