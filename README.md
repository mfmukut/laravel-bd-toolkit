# Laravel BD Toolkit

Normalize Bangladesh mobile numbers, convert digits and populate district selectors. Works in plain PHP 8.2+ and includes a closure for Laravel forms. No provider registration, database or network access is required.

## Registry installation

After publication, run the following in your application directory.

```sh
composer require mfmukut/laravel-bd-toolkit
```

## Install and try locally

From the package root with Composer 2 installed, run

```sh
composer install
composer test
composer demo
```

The [CLI demo](examples/demo.php) prints a masked international-format synthetic number, Bengali digits, Chattogram and a count of 64 districts.

To install in a Laravel application with this folder next to it, run these commands in the application directory. Adjust the relative path as needed.

```sh
composer config repositories.bdtoolkit path ../laravel-bd-toolkit
composer require "mfmukut/laravel-bd-toolkit:*@dev"
```

## Laravel form example

Inside a controller receiving an Illuminate HTTP request, validate the original string before storing a normalized value.

```php
use OpenTools\BdToolkit\Mobile;

$input = $request->validate(['mobile' => ['required', 'string', Mobile::rule()]]);
$normalized = Mobile::international($input['mobile']);
```

## Standalone example

```php
require 'vendor/autoload.php';

use OpenTools\BdToolkit\{Digits, District, Mobile};

echo Digits::ascii('Order ১২');                // Order 12
echo Digits::bengali('42');                   // ৪২
echo District::normalize('Bogra');            // Bogura
echo count(District::byDivision()['Dhaka']);  // 13
echo count(District::all());                  // 64
var_dump(Mobile::local('invalid'));            // NULL
```

## Behavior and limits

- Keep numbers as strings. Local format begins with 013–019 and contains 11 digits. International prefixes +880, 880 and 00880 are supported. Spaces, tabs and hyphens are ignored. A bare ten-digit number is rejected.
- Both formatters return null on invalid input. Matching a pattern does not verify ownership, carrier or reachability.
- District names use English spellings with selected aliases and an optional City suffix. Unknown names return null. The list is bundled and does not update automatically.
- Digit conversion preserves punctuation and other text.

## License

MIT
