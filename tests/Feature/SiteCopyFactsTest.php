<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Facts confirmed by the owner on 2026-11-20 stay consistent in both languages: over 1,000 pools,
 * a 5 year vinyl frame warranty (set 2026-12-14), no unsourced safety claims, and no em dashes in site copy.
 */
class SiteCopyFactsTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function locales(): array
    {
        return [
            'English' => ['en_MY'],
            'Malay' => ['ms_MY'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function strings(string $locale): array
    {
        return array_filter(require lang_path("{$locale}/strings.php"), 'is_string');
    }

    #[DataProvider('locales')]
    public function test_retired_claims_do_not_come_back(string $locale): void
    {
        $retired = [
            '20 to 30 year', '20 hingga 30 tahun',
            'nearly a thousand', 'hampir seribu',
            'bathtub', 'tab mandi',
            'West Malaysia', 'Semenanjung Malaysia',
        ];

        foreach ($this->strings($locale) as $key => $value) {
            foreach ($retired as $phrase) {
                $this->assertStringNotContainsStringIgnoringCase($phrase, $value, "{$locale} {$key} still says \"{$phrase}\"");
            }
        }
    }

    #[DataProvider('locales')]
    public function test_site_copy_has_no_em_dashes(string $locale): void
    {
        foreach ($this->strings($locale) as $key => $value) {
            $this->assertStringNotContainsString('—', $value, "{$locale} {$key} has an em dash");
        }
    }

    public function test_no_installed_pool_is_called_portable(): void
    {
        foreach (['table_concrete_body_7', 'table_vinyl_body_7', 'table_fibreglass_body_7'] as $key) {
            $this->assertNotSame('Portable.', $this->strings('en_MY')[$key]);
            $this->assertNotSame('Boleh dimudah alih.', $this->strings('ms_MY')[$key]);
        }
    }

    public function test_vinyl_install_time_always_excludes_ordering_time(): void
    {
        $en = $this->strings('en_MY');
        $ms = $this->strings('ms_MY');

        foreach (['pools_vinyl_desc', 'our_pools_vinyl_overview', 'table_vinyl_body_1', 'vinyl_pool_subtitle_heading', 'vinyl_pool_meta_description', 'vinyl_pool_body', 'vinyl_pool_advantage_2_desc'] as $key) {
            $this->assertStringContainsString('not including ordering time', $en[$key], "en {$key}");
            $this->assertStringContainsString('tidak termasuk masa untuk diperoleh', $ms[$key], "ms {$key}");
        }
    }

    public function test_vinyl_warranty_and_pool_count_match_in_both_languages(): void
    {
        $en = $this->strings('en_MY');
        $ms = $this->strings('ms_MY');

        foreach (['our_pools_vinyl_overview', 'table_vinyl_body_8', 'vinyl_pool_subtitle_heading', 'vinyl_pool_meta_description', 'vinyl_pool_body'] as $key) {
            $this->assertStringContainsString('5 year warranty', $en[$key], "en {$key}");
            $this->assertStringContainsString('jaminan 5 tahun', $ms[$key], "ms {$key}");
            $this->assertStringNotContainsString('5 to 10', $en[$key], "en {$key}");
            $this->assertStringNotContainsString('5 hingga 10', $ms[$key], "ms {$key}");
        }
        $this->assertStringContainsString('over 1,000 pools', $en['trust_body']);
        $this->assertStringContainsString('lebih 1,000 kolam', $ms['trust_body']);
    }

    public function test_vinyl_frames_are_stainless_steel_and_heater_is_optional(): void
    {
        $en = $this->strings('en_MY');
        $ms = $this->strings('ms_MY');

        $this->assertStringContainsString('stainless steel walls', $en['vinyl_pool_step_5_description']);
        $this->assertStringContainsString('keluli tahan karat', $ms['vinyl_pool_step_5_description']);
        $this->assertStringContainsString('Stainless Steel', $en['cf_step_2_input_steelstructure']);
        $this->assertStringContainsString('Keluli Tahan Karat', $ms['cf_step_2_input_steelstructure']);
        $this->assertStringContainsString('heater is optional', $en['vinyl_pool_step_4_description']);
        $this->assertStringContainsString('salt chlorinator', $en['vinyl_pool_step_4_description']);
        $this->assertStringContainsString('Pemanas adalah pilihan', $ms['vinyl_pool_step_4_description']);
        $this->assertStringContainsString('pengklorin garam', $ms['vinyl_pool_step_4_description']);
    }

    public function test_vinyl_maintenance_emptying_and_faq_sizes_do_not_contradict(): void
    {
        $en = $this->strings('en_MY');
        $ms = $this->strings('ms_MY');

        $this->assertSame('Low - Medium.', $en['table_vinyl_body_5']);
        $this->assertSame('Low.', $en['table_fibreglass_body_5']);
        $this->assertSame('Rendah - Sederhana.', $ms['table_vinyl_body_5']);
        $this->assertSame('Rendah.', $ms['table_fibreglass_body_5']);

        $this->assertStringNotContainsString('Cannot be emptied', $en['table_vinyl_body_9']);
        $this->assertStringNotContainsString('Tidak boleh dikosongkan', $ms['table_vinyl_body_9']);

        $this->assertStringNotContainsString('Every pool is custom built', $en['faq_popular_pool_size_answer_1']);
        $this->assertStringContainsString('Vinyl and fibreglass pools come in set sizes', $en['faq_popular_pool_size_answer_1']);
        $this->assertStringContainsString('Kolam vinil dan gentian kaca datang dalam saiz yang tetap', $ms['faq_popular_pool_size_answer_1']);
        $this->assertStringContainsString('salt chlorinator', $en['faq_kind_maintenance_answer_steps_4_detail']);
        $this->assertStringContainsString('pengklorin garam', $ms['faq_kind_maintenance_answer_steps_4_detail']);
    }
}
