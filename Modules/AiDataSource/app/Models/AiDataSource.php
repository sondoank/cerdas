<?php

namespace Modules\AiDataSource\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AiDataSource extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'file_path',
        'google_sheet_url',
        'prompt_additional',
        'ai_model',
        'system_prompt',
        'business_context',
        'source_type',
        'is_active',
        'last_synced_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    /**
     * Get the user that owns the AI Data Source.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function getContextText()
    {
        if ($this->google_sheet_url) {
            return \Illuminate\Support\Facades\Cache::remember("ads_gsheet_{$this->id}", 600, function () {
                $content = $this->fetchGoogleSheet($this->google_sheet_url);
                return $content ?: $this->prompt_additional;
            });
        }
        return $this->prompt_additional;
    }

    private function fetchGoogleSheet($url)
    {
        try {
            if (preg_match('/\/d\/(.*?)(\/|$)/', $url, $matches)) {
                $spreadsheetId = $matches[1];
                $exportUrl = "https://docs.google.com/spreadsheets/d/{$spreadsheetId}/export?format=csv";
                
                $csvData = @file_get_contents($exportUrl);
                if ($csvData === false) return null;

                $lines = explode("\n", $csvData);
                $data = [];
                foreach ($lines as $line) {
                    $cells = str_getcsv($line);
                    $data[] = implode(' | ', $cells);
                }

                return "Data Produk (Google Sheets Sinkron):\n" . implode("\n", $data);
            }
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
