<?php

namespace Rappasoft\LaravelLivewireTables\Features;

use Livewire\ComponentHook;
use Livewire\Exceptions\MethodNotFoundException;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use ReflectionMethod;

/**
 * Livewire lets the browser call every public method of a component, and this package's
 * configuration methods (setPrimaryKey(), setConfigurableArea(), ...) have to be public.
 * Only the methods a table lists in browserCallableMethods() stay reachable.
 */
class GuardBrowserCalls extends ComponentHook
{
    public function call(string $method, mixed $params, mixed $returnEarly): void
    {
        if (! $this->component instanceof DataTableComponent || ! method_exists($this->component, $method)) {
            return;
        }

        // Even an application-defined public callback must go through storeReorder()
        // so that row membership, fields and the reordering setting are checked.
        if (strcasecmp($method, $this->component->getReorderMethod()) === 0) {
            throw new MethodNotFoundException($method);
        }

        // Leave other application actions and Livewire's pagination methods alone.
        $packageSource = dirname(__DIR__).DIRECTORY_SEPARATOR;

        if (! str_starts_with((string) (new ReflectionMethod($this->component, $method))->getFileName(), $packageSource)) {
            return;
        }

        if (! in_array($method, $this->component->browserCallableMethods(), true)) {
            throw new MethodNotFoundException($method);
        }
    }
}
