@extends('layouts.app')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap');

        :root {
            --blue: #1e40af;
            --blue-mid: #2563eb;
            --blue-light: #eff6ff;
            --blue-muted: #bfdbfe;
            --red: #dc2626;
            --red-light: #fef2f2;
            --red-muted: #fecaca;
            --green: #16a34a;
            --green-light: #f0fdf4;
            --green-muted: #bbf7d0;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-400: #94a3b8;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;
            --slate-50: #f8fafc;
            --white: #ffffff;
            --radius: 14px;
            --radius-sm: 9px;
            --shadow: 0 1px 3px rgba(15, 23, 42, .07), 0 1px 2px rgba(15, 23, 42, .04);
            --shadow-md: 0 4px 16px rgba(15, 23, 42, .08);
        }

        * {
            box-sizing: border-box;
        }

        .prediksi-page {
            font-family: 'DM Sans', sans-serif;
            max-width: 1100px;
        }

        /* ── Page header ── */
        .ph {
            margin-bottom: 24px;
        }

        .ph-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--slate-900);
            margin: 0 0 4px;
            letter-spacing: -0.4px;
        }

        .ph-sub {
            font-size: 13.5px;
            color: var(--slate-500);
            margin: 0;
        }

        /* ── Card base ── */
        .pcard {
            background: var(--white);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
        }

        .pcard-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding-bottom: 13px;
            border-bottom: 1px solid var(--slate-100);
        }

        .pcard-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .icon-blue {
            background: var(--blue-light);
        }

        .icon-teal {
            background: #f0fdfa;
        }

        .icon-amber {
            background: #fffbeb;
        }

        .icon-purple {
            background: #f5f3ff;
        }

        .pcard-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--slate-900);
            margin: 0;
        }

        /* ── Form fields ── */
        .field {
            margin-bottom: 12px;
        }

        .field:last-of-type {
            margin-bottom: 0;
        }

        .field label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--slate-500);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .field input,
        .field select {
            width: 100%;
            padding: 9px 12px;
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-sm);
            color: var(--slate-900);
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            margin: 0;
            appearance: none;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }

        .field input:focus,
        .field select:focus {
            outline: none;
            border-color: var(--blue-mid);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
            background: var(--white);
        }

        /* ── Submit button ── */
        .btn-predict {
            width: 100%;
            margin-top: 14px;
            padding: 11px;
            background: var(--blue);
            color: var(--white);
            border: none;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            font-weight: 700;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            letter-spacing: 0.2px;
            transition: background .15s, transform .1s, box-shadow .15s;
            box-shadow: 0 2px 8px rgba(30, 64, 175, .25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-predict:hover {
            background: var(--blue-mid);
            box-shadow: 0 4px 14px rgba(37, 99, 235, .35);
            transform: translateY(-1px);
        }

        .btn-predict:active {
            transform: translateY(0);
        }

        /* ════════════════════════════════════════
               LAYOUT UTAMA — Asymmetric bento grid
               ════════════════════════════════════════ */

        /* Baris 1: Form (kiri lebar) + Hasil Prediksi (kanan) */
        .row-top {
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 16px;
            margin-bottom: 16px;
            align-items: start;
        }

        /* Form 2-kolom di dalam card kiri */
        .form-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 18px;
        }

        /* Baris 2: Visualisasi (kiri) + Distribusi Dataset (kanan lebar) */
        .row-bottom {
            display: grid;
            grid-template-columns: 2fr 3fr;
            gap: 16px;
            align-items: start;
        }

        /* ── Result status banner ── */
        .status-banner {
            border-radius: 11px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .status-banner.stroke {
            background: linear-gradient(135deg, #fef2f2, #fff5f5);
            border: 1px solid var(--red-muted);
        }

        .status-banner.aman {
            background: linear-gradient(135deg, #f0fdf4, #f7fffe);
            border: 1px solid var(--green-muted);
        }

        .status-emoji {
            font-size: 28px;
            line-height: 1;
        }

        .status-label {
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .status-banner.stroke .status-label {
            color: var(--red);
        }

        .status-banner.aman .status-label {
            color: var(--green);
        }

        .status-value {
            font-size: 18px;
            font-weight: 700;
            color: var(--slate-900);
        }

        /* ── Result rows ── */
        .rrow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 13px;
            border-radius: 9px;
            background: var(--slate-50);
            border: 1px solid var(--slate-100);
            margin-bottom: 7px;
            transition: background .15s;
        }

        .rrow:last-child {
            margin-bottom: 0;
        }

        .rrow:hover {
            background: var(--blue-light);
            border-color: var(--blue-muted);
        }

        .rrow-key {
            font-size: 12px;
            font-weight: 500;
            color: var(--slate-500);
        }

        .rrow-val {
            font-size: 13.5px;
            font-weight: 700;
            font-family: 'DM Mono', monospace;
        }

        .rrow-val.red {
            color: var(--red);
        }

        .rrow-val.green {
            color: var(--green);
        }

        .rrow-val.blue {
            color: var(--blue);
        }

        /* ── Bar chart ── */
        .bar-group {
            margin-bottom: 16px;
        }

        .bar-group:last-child {
            margin-bottom: 0;
        }

        .bar-meta {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 6px;
        }

        .bar-name {
            font-size: 12px;
            font-weight: 600;
            color: var(--slate-700);
        }

        .bar-pct {
            font-size: 12.5px;
            font-weight: 700;
            font-family: 'DM Mono', monospace;
        }

        .bar-pct.red {
            color: var(--red);
        }

        .bar-pct.green {
            color: var(--green);
        }

        .bar-pct.blue {
            color: var(--blue);
        }

        .bar-track {
            height: 8px;
            background: var(--slate-100);
            border-radius: 999px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: 999px;
            transition: width .8s cubic-bezier(.4, 0, .2, 1);
        }

        .bar-fill.red {
            background: linear-gradient(90deg, #f87171, #dc2626);
        }

        .bar-fill.green {
            background: linear-gradient(90deg, #4ade80, #16a34a);
        }

        .bar-fill.blue {
            background: linear-gradient(90deg, #60a5fa, #1e40af);
        }

        .bar-divider {
            border: none;
            border-top: 1px solid var(--slate-100);
            margin: 16px 0;
        }

        /* ── Empty state ── */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
            text-align: center;
            min-height: 160px;
        }

        .empty-icon {
            font-size: 34px;
            margin-bottom: 10px;
            opacity: .5;
        }

        .empty-state p {
            margin: 0 0 4px;
            font-size: 13px;
            font-weight: 600;
            color: var(--slate-500);
        }

        .empty-state small {
            font-size: 11.5px;
            color: var(--slate-400);
        }

        /* ════════════════════════════════════
               DISTRIBUSI DATASET — Donut + legend
               ════════════════════════════════════ */
        .dist-wrap {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 24px;
            align-items: center;
        }

        .donut-wrap {
            position: relative;
            width: 140px;
            height: 140px;
            flex-shrink: 0;
        }

        .donut-wrap svg {
            display: block;
        }

        .donut-center {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .donut-total {
            font-size: 22px;
            font-weight: 700;
            color: var(--slate-900);
            font-family: 'DM Mono', monospace;
            line-height: 1;
        }

        .donut-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--slate-400);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 3px;
        }

        .dist-legend {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .legend-item {}

        .legend-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .legend-dot-label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--slate-700);
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .legend-count {
            font-size: 12px;
            font-weight: 700;
            font-family: 'DM Mono', monospace;
            color: var(--slate-500);
        }

        .legend-bar-track {
            height: 6px;
            background: var(--slate-100);
            border-radius: 999px;
            overflow: hidden;
        }

        .legend-bar-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 1s cubic-bezier(.4, 0, .2, 1);
        }

        /* ── Stat chips bawah distribusi ── */
        .dist-chips {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid var(--slate-100);
        }

        .chip {
            background: var(--slate-50);
            border: 1px solid var(--slate-100);
            border-radius: 9px;
            padding: 10px 12px;
            text-align: center;
        }

        .chip-val {
            font-size: 16px;
            font-weight: 700;
            font-family: 'DM Mono', monospace;
            color: var(--slate-900);
            display: block;
            line-height: 1.2;
        }

        .chip-val.red {
            color: var(--red);
        }

        .chip-val.green {
            color: var(--green);
        }

        .chip-key {
            font-size: 10.5px;
            font-weight: 600;
            color: var(--slate-400);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            display: block;
            margin-top: 3px;
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {

            .row-top,
            .row-bottom {
                grid-template-columns: 1fr;
            }

            .form-inner {
                grid-template-columns: 1fr 1fr;
            }

            .dist-chips {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 600px) {
            .form-inner {
                grid-template-columns: 1fr;
            }

            .dist-wrap {
                grid-template-columns: 1fr;
                justify-items: center;
            }

            .dist-chips {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>

    <div class="prediksi-page">

        <div class="ph">
            <h1 class="ph-title">🔬 Prediksi Risiko Stroke</h1>
            <p class="ph-sub">Masukkan data klinis pasien · Model SVM dengan Kernel RBF</p>
        </div>

        {{-- ═══ BARIS 1: Form lebar + Hasil Prediksi ═══ --}}
        <div class="row-top">

            {{-- Form card (kiri, lebar) --}}
            <div class="pcard">
                <div class="pcard-header">
                    <div class="pcard-icon icon-blue">📋</div>
                    <h3 class="pcard-title">Data Pasien</h3>
                </div>

                <form action="{{ route('prediksi.predict') }}" method="POST">
                    @csrf
                    <div class="form-inner">

                        {{-- Kolom 1 --}}
                        <div>
                            <div class="field">
                                <label>Usia (Tahun)</label>
                                <input type="number" name="age" value="{{ old('age', 55) }}" required>
                            </div>
                            <div class="field">
                                <label>Jenis Kelamin</label>
                                <select name="gender">
                                    <option value="Male">Laki-laki</option>
                                    <option value="Female">Perempuan</option>
                                </select>
                            </div>
                            <div class="field">
                                <label>Status Pernikahan</label>
                                <select name="ever_married">
                                    <option value="Yes">Sudah Menikah</option>
                                    <option value="No">Belum Menikah</option>
                                </select>
                            </div>
                            <div class="field">
                                <label>Tipe Tempat Tinggal</label>
                                <select name="Residence_type">
                                    <option value="Urban">Perkotaan</option>
                                    <option value="Rural">Pedesaan</option>
                                </select>
                            </div>
                            <div class="field">
                                <label>Jenis Pekerjaan</label>
                                <select name="work_type">
                                    <option value="Private">Swasta</option>
                                    <option value="Self-employed">Wiraswasta</option>
                                    <option value="Govt_job">PNS / Pemerintah</option>
                                    <option value="children">Anak-anak</option>
                                    <option value="Never_worked">Belum Pernah Bekerja</option>
                                </select>
                            </div>
                        </div>

                        {{-- Kolom 2 --}}
                        <div>
                            <div class="field">
                                <label>Glukosa Rata-rata (mg/dL)</label>
                                <input type="number" step="0.1" name="avg_glucose_level"
                                    value="{{ old('avg_glucose_level', 100) }}" required>
                            </div>
                            <div class="field">
                                <label>BMI</label>
                                <input type="number" step="0.1" name="bmi" value="{{ old('bmi', 28) }}" required>
                            </div>
                            <div class="field">
                                <label>Hipertensi</label>
                                <select name="hypertension">
                                    <option value="0">Tidak</option>
                                    <option value="1">Ya</option>
                                </select>
                            </div>
                            <div class="field">
                                <label>Penyakit Jantung</label>
                                <select name="heart_disease">
                                    <option value="0">Tidak</option>
                                    <option value="1">Ya</option>
                                </select>
                            </div>
                            <div class="field">
                                <label>Status Merokok</label>
                                <select name="smoking_status">
                                    <option value="never smoked">Tidak Pernah Merokok</option>
                                    <option value="formerly smoked">Pernah Merokok</option>
                                    <option value="smokes">Merokok</option>
                                    <option value="Unknown">Tidak Diketahui</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-predict">
                        <span>🔬</span> Jalankan Prediksi SVM
                    </button>
                </form>
            </div>

            {{-- Hasil Prediksi (kanan) --}}
            <div class="pcard">
                <div class="pcard-header">
                    <div class="pcard-icon icon-blue">🧠</div>
                    <h3 class="pcard-title">Hasil Prediksi</h3>
                </div>

                @if (session('result'))
                    @php
                        $isStroke = session('result.kode_prediksi') == 1;
                    @endphp

                    <div class="status-banner {{ $isStroke ? 'stroke' : 'aman' }}">
                        <div class="status-emoji">{{ $isStroke ? '⚠️' : '✅' }}</div>
                        <div>
                            <div class="status-label">Hasil Diagnosa</div>
                            <div class="status-value">{{ session('result.prediksi_final') }}</div>
                        </div>
                    </div>

                    <div class="rrow">
                        <span class="rrow-key">Probabilitas Stroke</span>
                        <span class="rrow-val red">{{ session('result.probabilitas_stroke') }}%</span>
                    </div>
                    <div class="rrow">
                        <span class="rrow-key">Probabilitas Tidak Stroke</span>
                        <span class="rrow-val green">{{ session('result.probabilitas_tidak_stroke') }}%</span>
                    </div>
                    <div class="rrow">
                        <span class="rrow-key">Confidence Model</span>
                        <span class="rrow-val blue">{{ session('result.confidence') }}%</span>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">🧠</div>
                        <p>Belum ada hasil prediksi</p>
                        <small>Isi form lalu klik tombol prediksi</small>
                    </div>
                @endif
            </div>
        </div>

        {{-- ═══ BARIS 2: Visualisasi + Distribusi Dataset ═══ --}}
        <div class="row-bottom">

            {{-- Visualisasi Probabilitas (kiri) --}}
            <div class="pcard">
                <div class="pcard-header">
                    <div class="pcard-icon icon-teal">📊</div>
                    <h3 class="pcard-title">Visualisasi Probabilitas</h3>
                </div>

                @if (session('result'))
                    <div class="bar-group">
                        <div class="bar-meta">
                            <span class="bar-name">Stroke</span>
                            <span class="bar-pct red">{{ session('result.probabilitas_stroke') }}%</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill red" style="width: {{ session('result.probabilitas_stroke') }}%"></div>
                        </div>
                    </div>

                    <div class="bar-group">
                        <div class="bar-meta">
                            <span class="bar-name">Tidak Stroke</span>
                            <span class="bar-pct green">{{ session('result.probabilitas_tidak_stroke') }}%</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill green" style="width: {{ session('result.probabilitas_tidak_stroke') }}%">
                            </div>
                        </div>
                    </div>

                    <hr class="bar-divider">

                    <div class="bar-group">
                        <div class="bar-meta">
                            <span class="bar-name">Confidence Model</span>
                            <span class="bar-pct blue">{{ session('result.confidence') }}%</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill blue" style="width: {{ session('result.confidence') }}%"></div>
                        </div>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">📊</div>
                        <p>Grafik belum tersedia</p>
                        <small>Akan muncul setelah prediksi dijalankan</small>
                    </div>
                @endif
            </div>

            {{-- Distribusi Kelas Dataset (kanan, lebar) --}}
            {{-- Distribusi Kelas Dataset (kanan, lebar) --}}
            <div class="pcard">
                <div class="pcard-header">
                    <div class="pcard-icon icon-amber">🗂</div>
                    <h3 class="pcard-title">Distribusi Kelas Dataset</h3>
                </div>

                @php
                    $totalDataset = $stats['total'] ?? 0;
                    $positif = $stats['stroke_positive'] ?? 0;
                    $negatif = $stats['stroke_negative'] ?? 0;
                    $persenPositif = $stats['positive_percent'] ?? 0;
                    $persenNegatif = $stats['negative_percent'] ?? 0;

                    $circumference = 339.3;
                    $offsetPositif = $circumference * (1 - $persenPositif / 100);
                @endphp

                <div class="dist-wrap">
                    <div class="donut-wrap">
                        <svg width="140" height="140" viewBox="0 0 140 140">
                            <circle cx="70" cy="70" r="54" fill="none" stroke="#f1f5f9"
                                stroke-width="16" />

                            <circle cx="70" cy="70" r="54" fill="none" stroke="#16a34a"
                                stroke-width="16" stroke-dasharray="{{ $circumference }}" stroke-dashoffset="0"
                                stroke-linecap="round" transform="rotate(-90 70 70)" style="opacity:.25" />

                            <circle cx="70" cy="70" r="54" fill="none" stroke="#dc2626"
                                stroke-width="16" stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $offsetPositif }}" stroke-linecap="round"
                                transform="rotate(-90 70 70)" />
                        </svg>

                        <div class="donut-center">
                            <span class="donut-total">{{ number_format($totalDataset, 0, ',', '.') }}</span>
                            <span class="donut-label">Sampel</span>
                        </div>
                    </div>

                    <div class="dist-legend">
                        <div class="legend-item">
                            <div class="legend-top">
                                <div class="legend-dot-label">
                                    <span class="legend-dot" style="background:#16a34a;"></span>
                                    Tidak Stroke
                                </div>
                                <span class="legend-count">{{ number_format($negatif, 0, ',', '.') }}</span>
                            </div>

                            <div class="legend-bar-track">
                                <div class="legend-bar-fill"
                                    style="width:{{ $persenNegatif }}%; background:linear-gradient(90deg,#4ade80,#16a34a);">
                                </div>
                            </div>

                            <div
                                style="font-size:11px; color:var(--slate-400); margin-top:3px; font-family:'DM Mono',monospace;">
                                {{ $persenNegatif }}%
                            </div>
                        </div>

                        <div class="legend-item">
                            <div class="legend-top">
                                <div class="legend-dot-label">
                                    <span class="legend-dot" style="background:#dc2626;"></span>
                                    Stroke Positif
                                </div>
                                <span class="legend-count">{{ number_format($positif, 0, ',', '.') }}</span>
                            </div>

                            <div class="legend-bar-track">
                                <div class="legend-bar-fill"
                                    style="width:{{ $persenPositif }}%; background:linear-gradient(90deg,#f87171,#dc2626);">
                                </div>
                            </div>

                            <div
                                style="font-size:11px; color:var(--slate-400); margin-top:3px; font-family:'DM Mono',monospace;">
                                {{ $persenPositif }}%
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dist-chips">
                    <div class="chip">
                        <span class="chip-val">{{ number_format($totalDataset, 0, ',', '.') }}</span>
                        <span class="chip-key">Total</span>
                    </div>

                    <div class="chip">
                        <span class="chip-val red">{{ number_format($positif, 0, ',', '.') }}</span>
                        <span class="chip-key">Positif</span>
                    </div>

                    <div class="chip">
                        <span class="chip-val green">{{ number_format($negatif, 0, ',', '.') }}</span>
                        <span class="chip-key">Negatif</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
