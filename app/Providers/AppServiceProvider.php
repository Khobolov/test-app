<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerHasManySyncMacro();
    }

    /**
     * Register the sync macro for HasMany relationships.
     */
    private function registerHasManySyncMacro(): void
    {
        HasMany::macro('syncMany', function (array $rows): array {
            /** @var HasMany $this */
            $model = $this->getRelated();
            $key = $model->getKeyName();
            $existing = $this->pluck($key)->all();
            $incomingId = collect($rows)->pluck($key)->filter()->all();
    
            $changes = [
                'created' => [],
                'updated' => [],
                'deleted' => [],
            ];
    
            $toDelete = array_diff($existing, $incomingId);
            if ($toDelete) {
                $model->destroy($toDelete);
                $changes['deleted'] = array_values($toDelete);
            }
    
            foreach ($rows as $row) {
                if (empty($row[$key])) {
                    $created = $this->create($row);
                    $changes['created'][] = $created->{$key};
                    continue;
                }
    
                $this->where($key, $row[$key])->update($row);
                $changes['updated'][] = $row[$key];
            }
    
            return $changes;
        });
    }
}
