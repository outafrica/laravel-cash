<?php

namespace Outafrica\Cash;

/**
 * Cash pickup services, and checks of what is typed into their fields. Go and Rust give the same
 * answers. See docs/answers.md.
 */
class Cash
{
    /**
     * The alpha-2 codes of the countries with at least one cash pickup service, in alphabetical
     * order, to narrow laravel-country-utils' country list.
     *
     * @return list<string>
     */
    public function countries(): array
    {
        $countries = [];
        foreach (Data::files() as $country => $file) {
            if ($file['services'] !== []) {
                $countries[] = $country;
            }
        }

        return $countries;
    }
}
