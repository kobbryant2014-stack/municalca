<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceExtension('homepage_settings', 'value');
        $this->replaceExtension('tourism_places', 'main_image_path');
        $this->replaceExtension('tourism_galleries', 'image_path');
        $this->replaceExtension('news', 'image_path');
    }

    public function down(): void
    {
        $mappings = [
            'assets/hero/aniversario-calca-201.webp' => 'assets/hero/aniversario-calca-201.jpg',
            'assets/hero/aniversario-calca.webp' => 'assets/hero/aniversario-calca.png',
            'assets/hero/expo-calca-2026.webp' => 'assets/hero/expo-calca-2026.png',
            'assets/hero/feria-provincial-1.webp' => 'assets/hero/feria-provincial-1.jpg',
            'assets/hero/feria-provincial-2.webp' => 'assets/hero/feria-provincial-2.jpg',
            'assets/hero/fiestas-patrias-peru.webp' => 'assets/hero/fiestas-patrias-peru.png',
            'assets/tourism/ankasmarka.webp' => 'assets/tourism/ankasmarka.png',
            'assets/tourism/calispuquio.webp' => 'assets/tourism/calispuquio.png',
            'assets/tourism/huchuy-qosqo.webp' => 'assets/tourism/huchuy-qosqo.png',
            'assets/tourism/machacancha.webp' => 'assets/tourism/machacancha.png',
            'assets/tourism/urco.webp' => 'assets/tourism/urco.png',
            'assets/tourism/valle-sagrado.webp' => 'assets/tourism/valle-sagrado.png',
        ];

        foreach (['homepage_settings' => 'value', 'tourism_places' => 'main_image_path', 'tourism_galleries' => 'image_path', 'news' => 'image_path'] as $table => $column) {
            foreach ($mappings as $optimized => $original) {
                DB::table($table)->where($column, $optimized)->update([$column => $original]);
            }
        }
    }

    private function replaceExtension(string $table, string $column): void
    {
        DB::table($table)
            ->where($column, 'like', 'assets/%')
            ->where(function ($query) use ($column) {
                $query->where($column, 'like', '%.png')
                    ->orWhere($column, 'like', '%.jpg')
                    ->orWhere($column, 'like', '%.jpeg');
            })
            ->orderBy('id')
            ->each(function ($record) use ($table, $column) {
                $value = (string) $record->{$column};
                $optimized = preg_replace('/\.(?:png|jpe?g)$/i', '.webp', $value);

                if ($optimized !== null && file_exists(public_path($optimized))) {
                    DB::table($table)->where('id', $record->id)->update([$column => $optimized]);
                }
            });
    }
};
