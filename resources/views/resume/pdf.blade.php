<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #222; }

        .header { background-color: #1f2937; color: #fff; padding: 24px 30px; }
        .header h1 { font-size: 24px; font-weight: bold; }
        .header p.title { font-size: 14px; color: #d1d5db; margin-top: 4px; }
        .header .contact { margin-top: 10px; font-size: 12px; color: #9ca3af; }

        .body { padding: 24px 30px; }

        .section { margin-bottom: 20px; }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 4px;
            margin-bottom: 12px;
        }

        .grid { width: 100%; }
        .grid td { width: 50%; vertical-align: top; padding: 4px 0; }
        .detail-label { font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; }
        .detail-value { font-size: 13px; font-weight: bold; color: #111827; }

        .entry { margin-bottom: 12px; padding-left: 12px; border-left: 3px solid #d1d5db; }
        .entry-header { display: flex; justify-content: space-between; }
        .entry-position { font-weight: bold; font-size: 13px; }
        .entry-date { font-size: 11px; color: #6b7280; }
        .entry-company { font-size: 12px; color: #4b5563; margin-top: 2px; }
        .entry-desc { font-size: 12px; color: #374151; margin-top: 4px; }

        .skill {
            display: inline-block;
            background-color: #1f2937;
            color: #fff;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            margin: 3px 3px 3px 0;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <h1>{{ $profile['full_name'] }}</h1>
        <p class="title">{{ $profile['job_title'] }}</p>
        <p class="contact">
            {{ $profile['email'] }}
            @if($profile['phone']) &nbsp;|&nbsp; {{ $profile['phone'] }} @endif
            @if($profile['address']) &nbsp;|&nbsp; {{ $profile['address'] }} @endif
        </p>
    </div>

    <div class="body">

        <!-- Personal Details -->
        <div class="section">
            <div class="section-title">Personal Details</div>
            <table class="grid">
                @if(!empty($profile['dob_day']) && !empty($profile['dob_month']) && !empty($profile['dob_year']))
                <tr>
                    <td>
                        <div class="detail-label">Date of Birth</div>
                        <div class="detail-value">{{ $profile['dob_day'] }} {{ $profile['dob_month'] }} {{ $profile['dob_year'] }}</div>
                    </td>
                @endif
                @if(!empty($profile['place_of_birth']))
                    <td>
                        <div class="detail-label">Place of Birth</div>
                        <div class="detail-value">{{ $profile['place_of_birth'] }}</div>
                    </td>
                </tr>
                @endif
                <tr>
                @if(!empty($profile['gender']))
                    <td>
                        <div class="detail-label">Gender</div>
                        <div class="detail-value">{{ $profile['gender'] }}</div>
                    </td>
                @endif
                @if(!empty($profile['marital_status']))
                    <td>
                        <div class="detail-label">Marital Status</div>
                        <div class="detail-value">{{ $profile['marital_status'] }}</div>
                    </td>
                @endif
                </tr>
                <tr>
                @if(!empty($profile['nationality']))
                    <td>
                        <div class="detail-label">Nationality</div>
                        <div class="detail-value">{{ $profile['nationality'] }}</div>
                    </td>
                @endif
                @if(!empty($profile['driving_license']))
                    <td>
                        <div class="detail-label">Driving License</div>
                        <div class="detail-value">{{ $profile['driving_license'] }}</div>
                    </td>
                @endif
                </tr>
                <tr>
                @if(!empty($profile['city']))
                    <td>
                        <div class="detail-label">City / Town</div>
                        <div class="detail-value">{{ $profile['city'] }}</div>
                    </td>
                @endif
                @if(!empty($profile['zip_code']))
                    <td>
                        <div class="detail-label">Zip Code</div>
                        <div class="detail-value">{{ $profile['zip_code'] }}</div>
                    </td>
                @endif
                </tr>
                <tr>
                @if(!empty($profile['linkedin']))
                    <td>
                        <div class="detail-label">LinkedIn</div>
                        <div class="detail-value">{{ $profile['linkedin'] }}</div>
                    </td>
                @endif
                @if(!empty($profile['website']))
                    <td>
                        <div class="detail-label">Website</div>
                        <div class="detail-value">{{ $profile['website'] }}</div>
                    </td>
                @endif
                </tr>
            </table>
        </div>

        <!-- Summary -->
        @if(!empty($profile['summary']))
        <div class="section">
            <div class="section-title">Professional Summary</div>
            <p>{{ $profile['summary'] }}</p>
        </div>
        @endif

        <!-- Work Experience -->
        <div class="section">
            <div class="section-title">Work Experience</div>
            @forelse($profile['work_experiences'] as $exp)
            <div class="entry">
                <table width="100%"><tr>
                    <td class="entry-position">{{ $exp['position'] }}</td>
                    <td align="right" class="entry-date">
                        {{ \Carbon\Carbon::parse($exp['start_date'])->format('M Y') }} –
                        {{ $exp['end_date'] ? \Carbon\Carbon::parse($exp['end_date'])->format('M Y') : 'Present' }}
                    </td>
                </tr></table>
                <div class="entry-company">{{ $exp['company_name'] }}</div>
                <div class="entry-desc">{{ $exp['responsibilities'] }}</div>
            </div>
            @empty
            <p style="color:#9ca3af; font-style:italic;">No work experience added.</p>
            @endforelse
        </div>

        <!-- Education -->
        <div class="section">
            <div class="section-title">Education</div>
            @forelse($profile['education'] as $edu)
            <div class="entry">
                <table width="100%"><tr>
                    <td class="entry-position">{{ $edu['degree'] }} in {{ $edu['field_of_study'] }}</td>
                    <td align="right" class="entry-date">
                        {{ \Carbon\Carbon::parse($edu['start_date'])->format('M Y') }} –
                        {{ $edu['end_date'] ? \Carbon\Carbon::parse($edu['end_date'])->format('M Y') : 'Present' }}
                    </td>
                </tr></table>
                <div class="entry-company">{{ $edu['school_name'] }}</div>
                <div class="entry-desc">{{ $edu['description'] }}</div>
            </div>
            @empty
            <p style="color:#9ca3af; font-style:italic;">No education added.</p>
            @endforelse
        </div>

        <!-- Skills -->
        <div class="section">
            <div class="section-title">Skills</div>
            @forelse($profile['skills'] as $skill)
                <span class="skill">{{ $skill['skill_name'] }} ({{ $skill['proficiency_level'] }})</span>
            @empty
            <p style="color:#9ca3af; font-style:italic;">No skills added.</p>
            @endforelse
        </div>

    </div>
</body>
</html>