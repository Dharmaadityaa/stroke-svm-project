<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;

class PrediksiController extends Controller
{
    public function index()
    {
        $stats = $this->getDatasetStats();

        return view('prediksi.index', compact('stats'));
    }

    public function predict(Request $request)
    {
        $response = Http::post('http://127.0.0.1:5000/predict', [
            'gender' => $request->gender,
            'age' => $request->age,
            'hypertension' => $request->hypertension,
            'heart_disease' => $request->heart_disease,
            'ever_married' => $request->ever_married,
            'work_type' => $request->work_type,
            'Residence_type' => $request->Residence_type,
            'avg_glucose_level' => $request->avg_glucose_level,
            'bmi' => $request->bmi,
            'smoking_status' => $request->smoking_status,
        ]);

        $result = $response->json();

        return redirect()
            ->route('prediksi.index')
            ->with('result', $result)
            ->withInput();
    }

    private function getDatasetStats()
    {
        $path = public_path('datasets/dataset stroke.csv');

        $stats = [
            'total' => 0,
            'stroke_positive' => 0,
            'stroke_negative' => 0,
            'bmi_kosong' => 0,
            'positive_percent' => 0,
            'negative_percent' => 0,
        ];

        $rows = [];

        if (File::exists($path)) {
            $file = fopen($path, 'r');
            $header = fgetcsv($file);

            while (($data = fgetcsv($file)) !== false) {
                if (count($header) === count($data)) {
                    $row = array_combine($header, $data);

                    if (isset($row['stroke']) && in_array(trim($row['stroke']), ['0', '1'])) {
                        $rows[] = $row;
                    }
                }
            }

            fclose($file);

            $stats['total'] = count($rows);
            $stats['stroke_positive'] = collect($rows)->where('stroke', '1')->count();
            $stats['stroke_negative'] = collect($rows)->where('stroke', '0')->count();

            $stats['bmi_kosong'] = collect($rows)->filter(function ($row) {
                return empty($row['bmi']);
            })->count();

            if ($stats['total'] > 0) {
                $stats['positive_percent'] = round(($stats['stroke_positive'] / $stats['total']) * 100, 2);
                $stats['negative_percent'] = round(($stats['stroke_negative'] / $stats['total']) * 100, 2);
            }
        }

        return $stats;
    }

    public function dataset(Request $request)
    {
        $path = public_path('datasets/dataset stroke.csv');

        $rows = [];
        $stats = $this->getDatasetStats();

        if (File::exists($path)) {
            $file = fopen($path, 'r');
            $header = fgetcsv($file);

            while (($data = fgetcsv($file)) !== false) {
                if (count($header) === count($data)) {
                    $rows[] = array_combine($header, $data);
                }
            }

            fclose($file);
        }

        $filterStroke = $request->stroke;
        $filterGender = $request->gender;

        $filteredRows = collect($rows);

        if ($filterStroke !== null && $filterStroke !== '') {
            $filteredRows = $filteredRows->where('stroke', $filterStroke);
        }

        if ($filterGender !== null && $filterGender !== '') {
            $filteredRows = $filteredRows->where('gender', $filterGender);
        }

        $perPage = 10;
        $page = max((int) $request->get('page', 1), 1);

        $totalFiltered = $filteredRows->count();
        $totalPages = max(ceil($totalFiltered / $perPage), 1);

        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $paginatedRows = $filteredRows
            ->values()
            ->slice(($page - 1) * $perPage, $perPage);

        return view('dataset.index', compact(
            'stats',
            'paginatedRows',
            'filterStroke',
            'filterGender',
            'page',
            'totalPages',
            'totalFiltered',
            'perPage'
        ));
    }

    public function uploadDataset(Request $request)
    {
        $request->validate([
            'dataset' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('dataset');

        $filename = 'dataset stroke.csv';

        $file->move(public_path('datasets'), $filename);

        return back()->with('success', 'Dataset berhasil diupload.');
    }
}
