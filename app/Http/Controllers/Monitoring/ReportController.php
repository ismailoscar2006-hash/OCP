<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\Measurement;
use App\Models\Report;
use App\Models\WeatherData;
use App\Services\AirDecisionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index(AirDecisionService $decisionService)
    {
        return view('monitoring.reports', [
            'reports' => Report::query()->latest()->get(),
            'decision' => $decisionService->evaluate(),
        ]);
    }

    public function generate(Request $request, AirDecisionService $decisionService)
    {
        $decision = $decisionService->evaluate();
        $measurement = Measurement::query()->latest('measured_at')->with('pollutant')->first();
        $weather = WeatherData::query()->latest('recorded_at')->first();

        $stamp = now()->format('Ymd-His');
        $pdfPath = 'reports/airsafi-report-'.$stamp.'.pdf';
        $csvPath = 'reports/airsafi-report-'.$stamp.'.csv';

        $pdf = Pdf::loadView('monitoring.report-pdf', compact('decision', 'measurement', 'weather'));
        Storage::disk('public')->put($pdfPath, $pdf->output());

        $csvBody = $this->buildExcelCsv($decision, $measurement, $weather);
        Storage::disk('public')->put($csvPath, $csvBody);

        Report::query()->create([
            'title' => 'Rapport AirSafi',
            'description' => 'Export PDF et tableur (CSV pour Excel) — mesures et météo au moment de la génération.',
            'report_date' => now()->toDateString(),
            'file_path' => $pdfPath,
            'excel_path' => $csvPath,
        ]);

        return back()->with('success', 'Rapport PDF et export Excel (CSV) générés avec succès.');
    }

    /**
     * CSV avec BOM UTF-8 — ouverture directe dans Microsoft Excel.
     */
    private function buildExcelCsv(array $decision, ?Measurement $measurement, ?WeatherData $weather): string
    {
        $bom = "\xEF\xBB\xBF";
        $sep = ';';
        $esc = static function (?string $v): string {
            $v = (string) $v;
            $v = str_replace(["\r", "\n"], ' ', $v);

            return '"'.str_replace('"', '""', $v).'"';
        };

        $headers = [
            'Date / heure',
            'Émission',
            'Unité',
            'Direction vent',
            'Vitesse vent',
            'Pression',
            'Scénario',
            'Risque',
            'Décision',
            'Explication',
        ];

        $row = [
            now()->format('Y-m-d H:i:s'),
            $measurement?->value ?? '',
            $measurement?->pollutant?->unit ?? '',
            $weather?->wind_direction ?? '',
            $weather?->wind_speed ?? '',
            $weather?->pressure ?? '',
            $decision['scenario'] ?? '',
            $decision['risk'] ?? '',
            $decision['decision'] ?? '',
            $decision['explanation'] ?? '',
        ];

        $lines = [
            implode($sep, array_map($esc, $headers)),
            implode($sep, array_map($esc, $row)),
        ];

        return $bom.implode("\n", $lines);
    }
}
