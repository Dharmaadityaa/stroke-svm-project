@extends('layouts.app')

@section('content')

<h1 class="page-title">Dataset</h1>
<p class="subtitle">healthcare-dataset-stroke-data.csv · {{ number_format($stats['total'], 0, ',', '.') }} sampel</p>

<div class="card dataset-upload-card">
    <div class="dataset-grid">
        <div>
            <h3 class="section-title">📁 Upload Dataset Baru</h3>

            <p class="dataset-desc">
                Upload file <span class="tag">.csv</span> baru untuk
                <b>mengganti dataset lama</b> dan melatih ulang model dari awal.
                Kolom wajib yang harus ada di CSV:
            </p>

            <div class="column-tags">
                <span>gender</span>
                <span>age</span>
                <span>hypertension</span>
                <span>heart_disease</span>
                <span>ever_married</span>
                <span>work_type</span>
                <span>Residence_type</span>
                <span>avg_glucose_level</span>
                <span>bmi</span>
                <span>smoking_status</span>
                <span>stroke</span>
            </div>

            <form action="{{ route('dataset.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="step-actions">
                    <label class="mini-btn">
                        📄 Upload CSV
                        <input type="file" name="dataset" accept=".csv" required hidden>
                    </label>

                    <span>→</span>
                    <button type="button" class="mini-btn">🔍 Validasi Kolom</button>

                    <span>→</span>
                    <button type="button" class="mini-btn">⚙️ Encode & Imputasi</button>

                    <span>→</span>
                    <button type="submit" class="mini-btn">🔄 Ganti Dataset</button>

                    <span>→</span>
                    <span class="ready-btn">🧠 Siap Training</span>
                </div>
            </form>

            @if(session('success'))
                <div class="success-alert">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <form action="{{ route('dataset.upload') }}" method="POST" enctype="multipart/form-data" class="drop-zone">
            @csrf
            <label>
                <div class="folder-icon">📁</div>
                <strong>Klik atau drag & drop file CSV</strong>
                <small>Format: .csv · Header wajib ada · UTF-8</small>
                <input type="file" name="dataset" accept=".csv" required hidden onchange="this.form.submit()">
            </label>
        </form>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <span>Total Baris</span>
        <h2>{{ number_format($stats['total'], 0, ',', '.') }}</h2>
        <p class="good">Bawaan</p>
    </div>

    <div class="stat-card">
        <span>Stroke Positive</span>
        <h2>{{ number_format($stats['stroke_positive'], 0, ',', '.') }}</h2>
        <p class="danger">{{ $stats['positive_percent'] }}%</p>
    </div>

    <div class="stat-card">
        <span>Stroke Negative</span>
        <h2>{{ number_format($stats['stroke_negative'], 0, ',', '.') }}</h2>
        <p class="good">{{ $stats['negative_percent'] }}%</p>
    </div>

    <div class="stat-card">
        <span>BMI Kosong</span>
        <h2>{{ number_format($stats['bmi_kosong'], 0, ',', '.') }}</h2>
        <p class="warning">Diimputasi</p>
    </div>
</div>

<div class="card table-card">
    <form method="GET" action="{{ route('dataset.index') }}" class="table-filter">
        <select name="stroke" onchange="this.form.submit()">
            <option value="">Semua kelas</option>
            <option value="1" {{ $filterStroke === '1' ? 'selected' : '' }}>Stroke</option>
            <option value="0" {{ $filterStroke === '0' ? 'selected' : '' }}>Tidak Stroke</option>
        </select>

        <select name="gender" onchange="this.form.submit()">
            <option value="">Semua gender</option>
            <option value="Male" {{ $filterGender === 'Male' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Female" {{ $filterGender === 'Female' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <span>{{ number_format($totalFiltered, 0, ',', '.') }} baris</span>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gender</th>
                    <th>Usia</th>
                    <th>Hipertensi</th>
                    <th>P. Jantung</th>
                    <th>Menikah</th>
                    <th>Pekerjaan</th>
                    <th>Tempat</th>
                    <th>Glukosa</th>
                    <th>BMI</th>
                    <th>Merokok</th>
                    <th>Stroke</th>
                </tr>
            </thead>

            <tbody>
                @forelse($paginatedRows as $index => $row)
                    <tr>
                        <td>{{ (($page - 1) * $perPage) + $index + 1 }}</td>
                        <td>{{ $row['gender'] == 'Male' ? 'L' : 'P' }}</td>
                        <td>{{ $row['age'] }}</td>
                        <td>{{ $row['hypertension'] == 1 ? 'Ya' : 'Tidak' }}</td>
                        <td>{{ $row['heart_disease'] == 1 ? 'Ya' : 'Tidak' }}</td>
                        <td>{{ $row['ever_married'] == 'Yes' ? 'Ya' : 'Tidak' }}</td>
                        <td>
                            @if($row['work_type'] == 'Private')
                                Swasta
                            @elseif($row['work_type'] == 'Self-employed')
                                Wiraswasta
                            @elseif($row['work_type'] == 'Govt_job')
                                Pemerintah
                            @elseif($row['work_type'] == 'children')
                                Anak-anak
                            @elseif($row['work_type'] == 'Never_worked')
                                Belum Bekerja
                            @else
                                {{ $row['work_type'] }}
                            @endif
                        </td>
                        <td>{{ $row['Residence_type'] == 'Urban' ? 'Kota' : 'Desa' }}</td>
                        <td>{{ $row['avg_glucose_level'] }}</td>
                        <td>{{ $row['bmi'] ?: '-' }}</td>
                        <td>
                            @if($row['smoking_status'] == 'never smoked')
                                Tdk Pernah
                            @elseif($row['smoking_status'] == 'formerly smoked')
                                Pernah
                            @elseif($row['smoking_status'] == 'smokes')
                                Merokok
                            @else
                                Unknown
                            @endif
                        </td>
                        <td>
                            <span class="{{ $row['stroke'] == 1 ? 'stroke-badge' : 'no-stroke-badge' }}">
                                {{ $row['stroke'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" style="text-align:center; color:#94a3b8;">
                            Dataset belum tersedia atau data tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-box">
        <a class="page-btn {{ $page <= 1 ? 'disabled' : '' }}"
           href="{{ $page > 1 ? route('dataset.index', ['page' => $page - 1, 'stroke' => $filterStroke, 'gender' => $filterGender]) : '#' }}">
            &lt;
        </a>

        <span class="page-info">
            Halaman {{ $page }} dari {{ $totalPages ?: 1 }}
        </span>

        <a class="page-btn {{ $page >= $totalPages ? 'disabled' : '' }}"
           href="{{ $page < $totalPages ? route('dataset.index', ['page' => $page + 1, 'stroke' => $filterStroke, 'gender' => $filterGender]) : '#' }}">
            &gt;
        </a>
    </div>
</div>

<style>
    .dataset-upload-card {
        margin-bottom: 20px;
    }

    .dataset-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 36px;
        align-items: center;
    }

    .section-title {
        margin-top: 0;
        margin-bottom: 22px;
        font-size: 17px;
    }

    .dataset-desc {
        color: #64748b;
        line-height: 1.7;
        margin-bottom: 16px;
    }

    .tag {
        background: #eff6ff;
        padding: 4px 10px;
        border-radius: 6px;
        color: #1e40af;
    }

    .column-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }

    .column-tags span {
        color: #1e40af;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-family: monospace;
    }

    .step-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        color: #1e40af;
    }

    .mini-btn {
        width: auto;
        display: inline-block;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #64748b;
        padding: 10px 14px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: normal;
    }

    .mini-btn:hover {
        color: #1e40af;
        border-color: #1e40af;
    }

    .ready-btn {
        background: #eff6ff;
        color: #1e40af;
        border: 1px solid #bfdbfe;
        padding: 10px 14px;
        border-radius: 8px;
        font-weight: bold;
        font-size: 14px;
    }

    .drop-zone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        min-height: 170px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        cursor: pointer;
    }

    .drop-zone label {
        text-align: center;
        cursor: pointer;
        width: 100%;
        padding: 40px;
    }

    .folder-icon {
        font-size: 42px;
        margin-bottom: 12px;
    }

    .drop-zone strong {
        display: block;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .drop-zone small {
        color: #94a3b8;
    }

    .success-alert {
        margin-top: 18px;
        background: #f0fdf4;
        color: #15803d;
        padding: 12px 14px;
        border-radius: 8px;
        border: 1px solid #bbf7d0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }

    .stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }

    .stat-card span {
        color: #64748b;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
    }

    .stat-card h2 {
        margin: 8px 0 4px;
        font-size: 34px;
        color: #0f172a;
    }

    .stat-card p {
        display: inline-block;
        margin: 0;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: bold;
    }

    .good {
        background: #f0fdf4;
        color: #15803d;
    }

    .danger {
        background: #fef2f2;
        color: #dc2626;
    }

    .warning {
        background: #fefce8;
        color: #b45309;
    }

    .table-card {
        padding: 22px;
    }

    .table-filter {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-bottom: 16px;
    }

    .table-filter select {
        width: 180px;
        margin-bottom: 0;
    }

    .table-filter span {
        margin-left: auto;
        color: #64748b;
        font-family: monospace;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        overflow: hidden;
    }

    th {
        background: #f1f5f9;
        color: #64748b;
        text-transform: uppercase;
        font-size: 12px;
        padding: 13px;
        text-align: left;
        font-family: monospace;
        white-space: nowrap;
    }

    td {
        padding: 13px;
        border-top: 1px solid #e2e8f0;
        color: #0f172a;
        white-space: nowrap;
    }

    tr:hover td {
        background: #f8fafc;
    }

    .stroke-badge {
        background: #fef2f2;
        color: #dc2626;
        padding: 5px 10px;
        border-radius: 999px;
        font-weight: bold;
    }

    .no-stroke-badge {
        background: #f0fdf4;
        color: #15803d;
        padding: 5px 10px;
        border-radius: 999px;
        font-weight: bold;
    }

    .pagination-box {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 14px;
        margin-top: 18px;
    }

    .page-btn {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-weight: bold;
    }

    .page-btn:hover {
        border-color: #1e40af;
        color: #1e40af;
    }

    .page-btn.disabled {
        opacity: 0.4;
        pointer-events: none;
    }

    .page-info {
        color: #64748b;
        font-size: 14px;
    }
</style>

@endsection