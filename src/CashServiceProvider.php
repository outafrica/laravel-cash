<?php

namespace Outafrica\Cash;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Factory;
use Illuminate\Validation\Validator;
use InvalidArgumentException;
use Outafrica\Cash\Console\ReportCommand;

class CashServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Cash::class);
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'cash');
        $this->callAfterResolving('validator', fn (Factory $validator) => $this->rule($validator));

        if ($this->app->runningInConsole()) {
            $this->commands([ReportCommand::class]);
            $this->publishes([__DIR__.'/../lang' => $this->app->langPath('vendor/cash')], 'cash-lang');
        }
    }

    /**
     * The rule 'cash:<service>,<field>' or 'cash:<service>,<field>,<from>', such as
     * 'cash:ke.worldremit,phone'. It fails only when the check says the value isn't valid. An app's
     * own message wins over ours.
     */
    private function rule(Factory $factory): void
    {
        $factory->extend('cash', function (string $attribute, mixed $value, array $parameters, Validator $validator): bool {
            if (count($parameters) !== 2 && count($parameters) !== 3) {
                throw new InvalidArgumentException('The cash rule needs a service and a field, and may have a sending country, such as cash:ke.worldremit,phone,GB');
            }
            [$service, $field] = array_map('strval', $parameters);
            $from = isset($parameters[2]) ? (string) $parameters[2] : null;
            $cash = $this->app->make(Cash::class);
            $kind = $cash->kind($service, $field, $from);
            if (is_string($value) && $cash->check($service, $field, $value, $from)->valid) {
                return true;
            }
            $validator->fallbackMessages["{$attribute}.cash"] = trans('cash::validation.'.$kind->value);

            return false;
        });
    }
}
