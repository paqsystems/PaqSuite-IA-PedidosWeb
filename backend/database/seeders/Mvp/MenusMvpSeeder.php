<?php

namespace Database\Seeders\Mvp;

use App\Models\PqMenu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

final class MenusMvpSeeder extends Seeder
{
    public function run(): void
    {
        $menuItems = config('paqsuite_mvp.menuItems', []);
        $temporaryOrder = ((int) PqMenu::query()->max('orden')) + 100;

        foreach ($menuItems as $menuItem) {
            $existing = PqMenu::query()
                ->where('procedimiento', $menuItem['procedimiento'])
                ->first();

            if ($existing !== null) {
                continue;
            }

            $nextId = ((int) PqMenu::query()->max('id')) + 1;

            $menuKey = (string) ($menuItem['menuKey'] ?? $menuItem['procedimiento']);
            $labelKey = 'menu.'.$menuKey;

            $attributes = [
                'id' => $nextId,
                'procedimiento' => $menuItem['procedimiento'],
                'text' => (string) $menuItem['text'],
                'orden' => $temporaryOrder++,
                'enabled' => true,
                'routeName' => $menuItem['routeName'] ?? null,
                'tipo' => 'WEB',
                'tipo_proceso' => $this->normalizeTipoProceso((string) ($menuItem['tipoProceso'] ?? 'P')),
                'expanded' => false,
                'idparent' => 0,
            ];
            $this->applyMenuLabelKeyColumns($attributes, $labelKey);
            $this->applyMenuIconNameColumn($attributes, $menuItem);

            PqMenu::query()->create($attributes);

            Log::info("pq_menus: insertado procedimiento {$menuItem['procedimiento']} con id {$nextId}.");
        }

        $menusByProcedimiento = PqMenu::query()
            ->whereIn('procedimiento', array_column($menuItems, 'procedimiento'))
            ->get()
            ->keyBy('procedimiento');

        $children = array_values(array_filter(
            $menuItems,
            static fn (array $menuItem): bool => isset($menuItem['parentProcedimiento']) || isset($menuItem['idparent'])
        ));

        $roots = array_values(array_filter(
            $menuItems,
            static fn (array $menuItem): bool => ! isset($menuItem['parentProcedimiento']) && ! isset($menuItem['idparent'])
        ));

        foreach ([$children, $roots] as $itemsToSync) {
            foreach ($itemsToSync as $menuItem) {
                /** @var PqMenu|null $menu */
                $menu = $menusByProcedimiento->get($menuItem['procedimiento']);

                if ($menu === null) {
                    continue;
                }

                $parentProcedimiento = isset($menuItem['parentProcedimiento'])
                    ? (string) $menuItem['parentProcedimiento']
                    : null;

                $parentId = 0;
                if ($parentProcedimiento !== null && $parentProcedimiento !== '') {
                    /** @var PqMenu|null $parent */
                    $parent = $menusByProcedimiento->get($parentProcedimiento);
                    $parentId = $parent !== null ? (int) $parent->id : 0;
                } elseif (isset($menuItem['idparent'])) {
                    $parentId = (int) $menuItem['idparent'];
                }

                $menuKey = (string) ($menuItem['menuKey'] ?? $menuItem['procedimiento']);
                $labelKey = 'menu.'.$menuKey;
                $menu->text = (string) $menuItem['text'];
                $this->applyMenuLabelKeyColumnsOnModel($menu, $labelKey);
                $menu->orden = (int) $menuItem['orden'];
                $menu->enabled = true;
                $menu->routeName = $menuItem['routeName'] ?? null;
                $menu->tipo = 'WEB';
                $menu->tipo_proceso = $this->normalizeTipoProceso((string) ($menuItem['tipoProceso'] ?? 'P'));
                $menu->expanded = false;
                $menu->idparent = $parentId;
                $this->applyMenuIconNameOnModel($menu, $menuItem);

                if ($menu->isDirty()) {
                    $menu->save();
                    Log::info("pq_menus: actualizado procedimiento {$menuItem['procedimiento']}.");
                }
            }
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function applyMenuLabelKeyColumns(array &$attributes, string $labelKey): void
    {
        if (Schema::hasColumn('pq_menus', 'label_key')) {
            $attributes['label_key'] = $labelKey;
        }

        if (Schema::hasColumn('pq_menus', 'labelKey')) {
            $attributes['labelKey'] = $labelKey;
        }
    }

    private function applyMenuLabelKeyColumnsOnModel(PqMenu $menu, string $labelKey): void
    {
        if (Schema::hasColumn('pq_menus', 'label_key')) {
            $menu->label_key = $labelKey;
        }

        if (Schema::hasColumn('pq_menus', 'labelKey')) {
            $menu->labelKey = $labelKey;
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<string, mixed>  $menuItem
     */
    private function applyMenuIconNameColumn(array &$attributes, array $menuItem): void
    {
        if (! Schema::hasColumn('pq_menus', 'icon_name')) {
            return;
        }

        $icon = trim((string) ($menuItem['iconName'] ?? ''));
        $attributes['icon_name'] = $icon !== '' ? $icon : null;
    }

    /**
     * @param  array<string, mixed>  $menuItem
     */
    private function applyMenuIconNameOnModel(PqMenu $menu, array $menuItem): void
    {
        if (! Schema::hasColumn('pq_menus', 'icon_name')) {
            return;
        }

        $icon = trim((string) ($menuItem['iconName'] ?? ''));
        $menu->icon_name = $icon !== '' ? $icon : null;
    }

    private function normalizeTipoProceso(string $tipoProceso): string
    {
        $normalized = strtoupper(trim($tipoProceso));

        return match ($normalized) {
            'G', 'GRUPO' => 'G',
            'P', 'PROCESO' => 'P',
            'I', 'INFORME' => 'I',
            default => substr($normalized, 0, 1) ?: 'P',
        };
    }
}
