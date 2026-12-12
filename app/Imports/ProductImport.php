<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Illuminate\Support\Facades\Log;

class ProductImport implements ToCollection, WithHeadingRow, WithStartRow, WithCalculatedFormulas
{
    protected $headingRow;
    protected $startRow;
    protected $importedRows = 0;
    protected $skippedRows = 0;
    protected $errors = [];

    /**
     * Constructor with configurable row numbers
     */
    public function __construct(int $headingRow = 4, int $startRow = 8)
    {
        $this->headingRow = $headingRow;
        $this->startRow = $startRow;
    }

    /**
     * @return int
     */
    public function headingRow(): int
    {
        return $this->headingRow;
    }

    /**
     * @return int
     */
    public function startRow(): int
    {
        return $this->startRow;
    }

    /**
     * Get count of imported rows
     */
    public function getRowsImported(): int
    {
        return $this->importedRows;
    }

    /**
     * Get count of skipped rows
     */
    public function getRowsSkipped(): int
    {
        return $this->skippedRows;
    }

    /**
     * Get import errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Clean and validate data
     */
    private function cleanData($value)
    {
        if (is_null($value)) {
            return null;
        }

        // Convert to string and trim
        $cleaned = trim((string) $value);

        // Return null for empty strings
        if ($cleaned === '') {
            return null;
        }

        // Handle Excel formulas - you might want to log these
        if (strpos($cleaned, '=') === 0) {
            Log::warning("Excel formula detected in data: " . $cleaned);
            return null; // or handle differently based on your needs
        }

        return $cleaned;
    }

    /**
     * Convert numeric strings to appropriate types
     */
    private function convertNumeric($value)
    {
        $cleaned = $this->cleanData($value);

        if (is_null($cleaned)) {
            return null;
        }

        // Check if it's a numeric value
        if (is_numeric($cleaned)) {
            // Return as float if it contains decimal, otherwise as integer
            return strpos($cleaned, '.') !== false ? (float) $cleaned : (int) $cleaned;
        }

        return $cleaned;
    }

    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        foreach ($collection as $index => $row) {
            try {
                // Skip rows with missing essential data
                if (empty($row['alaamyl'])) {
                    $this->skippedRows++;
                    Log::info("Skipped row {$index}: Missing ID or product code");
                    continue;
                }

               

                // Create product with cleaned data
                Product::create([
                    'product_name' => $this->cleanData($row['asm_almntg_dakhly']),
                    'product_code' => $this->cleanData($row['rkm_almntg']),
                    'source' => $this->cleanData($row['alaamyl']),
                    'standard_size' => $this->cleanData($row['hgm_almntg_ccoz_almtaaarf_aalyh']),
                    'sample_count' => $this->convertNumeric($row['kmy_altaaby_pes']),
                    'net_weight' => $this->convertNumeric($row['ozn_almntg_gh']),
                    'pure_weight' => $this->convertNumeric($row['alozn_alsafy_kg']),
                    'total_weight' => $this->convertNumeric($row['aloznalagmaly_kg']),
                    'carton_name' => $this->cleanData($row['asm_alkrton']),
                    'carton_size' => $this->cleanData($row['kyas_alkrton_altolalaardalartfaaa']),
                    'carton_weight' => $this->convertNumeric($row['ozn_alkrton_gh']),
                    'carton_barcode' => $this->cleanData($row['barkod_alkrton']),
                    'product_material' => $this->cleanData($row['noaa_mad_almntg']),
                    'product_label_ar' => $this->cleanData($row['asm_almntg_aal_allybl_aarby']),
                    'product_label_en' => $this->cleanData($row['asm_almntg_aal_allybl_anglyzy']),
                    'wrapper_material' => $this->cleanData($row['noaa_mad_alghlaf']),
                    'wrapper_barcode' => $this->cleanData($row['barkod_alghlaf']),
                    'wrapper_size' => $this->cleanData($row['kyas_alghlaf_altol_alaard_cm']),
                    'wrapper_weight' => $this->convertNumeric($row['ozn_alghlaf_gh']),
                    'samples_per_bundle' => $this->convertNumeric($row['aadd_alaaynat_fy_alrbt']),
                    'bundles_per_carton' => $this->convertNumeric($row['aadd_alrbtat_fy_alkrton']),
                    'carton_layers' => $this->convertNumeric($row['aadd_tbkat_alkrton']),
                    'product_thickness' => $this->convertNumeric($row['smak_almntg_mic']),
                    'sheet_width' => $this->convertNumeric($row['aard_alshyt_mm']),
                    'cartons_per_palette' => $this->cleanData($row['aadd_alkratyn_aal_altbly_alkaaad_alartfaaa']),
                    'stock_percentage' => $this->convertNumeric($row['nsb_alsshtok']),
                ]);

                $this->importedRows++;
                Log::info("Successfully imported product: {$row['rkm_almntg']}");

            } catch (\Exception $e) {
                $this->errors[] = [
                    'row' => $index,
                    'product_code' => $row['rkm_almntg'] ?? 'Unknown',
                    'error' => $e->getMessage()
                ];
                Log::error("Error importing row {$index} (Product: {$row['rkm_almntg']}): " . $e->getMessage());
            }
        }

        // Log summary
        Log::info("Import completed - Imported: {$this->importedRows}, Skipped: {$this->skippedRows}, Errors: " . count($this->errors));
    }
}
