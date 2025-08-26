<!DOCTYPE html>
<html>
<head>
    <title>Academic Marksheet - {{ $student->name }}</title>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #2c3e50;
            line-height: 1.4;
            background-color: #ffffff;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #3498db;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .institution-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .document-title {
            font-size: 20px;
            color: #3498db;
            margin: 8px 0;
            font-weight: 600;
        }

        .academic-year {
            font-size: 12px;
            color: #7f8c8d;
            margin: 5px 0;
        }

        .student-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .info-grid {
            display: table;
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .info-row {
            display: table-row;
        }

        .info-cell {
            display: table-cell;
            padding: 8px 15px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
            width: 25%;
            background-color: #f8f9fa;
        }

        .info-value {
            color: #2c3e50;
            background-color: #ffffff;
        }

        .marks-section {
            margin-top: 25px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #ecf0f1;
        }

        .marks-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .marks-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 15px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .marks-table td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ecf0f1;
            font-size: 13px;
        }

        .marks-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .marks-table tbody tr:hover {
            background-color: #e3f2fd;
        }

        .subject-name {
            text-align: left !important;
            font-weight: 500;
        }

        .mark-value {
            font-weight: 600;
            font-size: 14px;
        }

        .grade-excellent { color: #27ae60; }
        .grade-good { color: #3498db; }
        .grade-fair { color: #f39c12; }
        .grade-poor { color: #e74c3c; }

        .grade-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .grade-a-plus { background-color: #27ae60; color: white; }
        .grade-a { background-color: #3498db; color: white; }
        .grade-b { background-color: #f39c12; color: white; }
        .grade-c { background-color: #95a5a6; color: white; }
        .grade-f { background-color: #e74c3c; color: white; }

        .summary-section {
            margin-top: 25px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
        }

        .summary-grid {
            display: table;
            width: 100%;
        }

        .summary-row {
            display: table-row;
        }

        .summary-cell {
            display: table-cell;
            padding: 8px 15px;
            text-align: center;
            border-right: 1px solid #dee2e6;
        }

        .summary-cell:last-child {
            border-right: none;
        }

        .summary-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .summary-value {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #6c757d;
            border-top: 1px solid #ecf0f1;
            padding-top: 15px;
        }

        .signature-section {
            margin-top: 50px;
            display: table;
            width: 100%;
        }

        .signature-box {
            display: table-cell;
            text-align: center;
            width: 50%;
            padding: 20px;
        }

        .signature-line {
            border-top: 1px solid #2c3e50;
            margin-top: 40px;
            padding-top: 8px;
            font-size: 12px;
            color: #6c757d;
        }

        .no-marks {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
            font-style: italic;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px dashed #dee2e6;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 72px;
            color: rgba(52, 152, 219, 0.05);
            font-weight: bold;
            z-index: -1;
            text-transform: uppercase;
            letter-spacing: 4px;
        }
    </style>
</head>

<body>
    <div class="watermark">OFFICIAL</div>

    <!-- Header -->
    <div class="header">
        <h1 class="institution-name">Academic Institution</h1>
        <h2 class="document-title">Student Marksheet</h2>
        <p class="academic-year">Academic Year: {{ date('Y') }}-{{ date('Y')+1 }}</p>
    </div>

    <!-- Student Information -->
    <div class="student-info">
        <div class="info-grid">
            <div class="info-row">
                <div class="info-cell info-label">Student Name</div>
                <div class="info-cell info-value">{{ $student->name }}</div>
                
            </div>
            <div class="info-row">
                <div class="info-cell info-label">Course</div>
                <div class="info-cell info-value">{{ $student->course->name ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
              <div class="info-cell info-label">Admission Number</div>
                <div class="info-cell info-value">{{ $student->admission_number ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    @if($marks->isEmpty())
        <div class="no-marks">
            <h3>No Assessment Records Available</h3>
            <p>Marks will be displayed here once assessments have been completed and recorded.</p>
        </div>
    @else
        <!-- Marks Section -->
        <div class="marks-section">
            <h3 class="section-title">Academic Performance</h3>
            
            <table class="marks-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">S.No</th>
                        <th style="width: 35%;">Subject</th>
                        <th style="width: 25%;">Course</th>
                        <th style="width: 15%;">Marks</th>
                        <th style="width: 17%;">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $total = 0; 
                        $maxMarks = $marks->count() * 100;
                    @endphp
                    @foreach($marks as $mark)
                        @php
                            $grade = '';
                            $gradeClass = '';
                            $markValue = $mark->mark;
                            
                            if($markValue >= 90) {
                                $grade = 'A+';
                                $gradeClass = 'grade-a-plus';
                            } elseif($markValue >= 80) {
                                $grade = 'A';
                                $gradeClass = 'grade-a';
                            } elseif($markValue >= 70) {
                                $grade = 'B';
                                $gradeClass = 'grade-b';
                            } elseif($markValue >= 60) {
                                $grade = 'C';
                                $gradeClass = 'grade-c';
                            } else {
                                $grade = 'F';
                                $gradeClass = 'grade-f';
                            }
                            
                            $total += $markValue;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="subject-name">{{ $mark->subject->name }}</td>
                            <td>{{ $mark->subject->course->name ?? 'N/A' }}</td>
                            <td class="mark-value {{ $markValue >= 80 ? 'grade-excellent' : ($markValue >= 70 ? 'grade-good' : ($markValue >= 60 ? 'grade-fair' : 'grade-poor')) }}">
                                {{ $markValue }}/100
                            </td>
                            <td>
                                <span class="grade-badge {{ $gradeClass }}">{{ $grade }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Summary Section -->
        <div class="summary-section">
            <h3 class="section-title">Performance Summary</h3>
            <div class="summary-grid">
                <div class="summary-row">
                    <div class="summary-cell">
                        <div class="summary-label">Total Marks</div>
                        <div class="summary-value">{{ $total }}/{{ $maxMarks }}</div>
                    </div>
                    <div class="summary-cell">
                        <div class="summary-label">Percentage</div>
                        <div class="summary-value">{{ $maxMarks > 0 ? number_format(($total / $maxMarks) * 100, 2) : 0 }}%</div>
                    </div>
                    <div class="summary-cell">
                        <div class="summary-label">Average Score</div>
                        <div class="summary-value">{{ $marks->count() > 0 ? number_format($total / $marks->count(), 1) : 0 }}/100</div>
                    </div>
                    <div class="summary-cell">
                        <div class="summary-label">Overall Grade</div>
                        <div class="summary-value">
                            @php
                                $percentage = $maxMarks > 0 ? ($total / $maxMarks) * 100 : 0;
                                $overallGrade = '';
                                if($percentage >= 90) $overallGrade = 'A+';
                                elseif($percentage >= 80) $overallGrade = 'A';
                                elseif($percentage >= 70) $overallGrade = 'B';
                                elseif($percentage >= 60) $overallGrade = 'C';
                                else $overallGrade = 'F';
                            @endphp
                            {{ $overallGrade }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endif


    <!-- Footer -->
    <div class="footer">
        <p>This is a computer-generated document. No signature is required.</p>
        <p>Generated on {{ date('d F Y \a\t H:i') }} | Document ID: MS-{{ $student->admission_number }}-{{ date('Ymd') }}</p>
    </div>

</body>
</html>