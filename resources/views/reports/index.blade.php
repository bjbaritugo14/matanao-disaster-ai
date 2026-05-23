@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <div class="pill">Web Records Module</div>
        <h1>Field Records</h1>
        <p class="muted">Database records used for damage assessment and recommendation processing.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('reports.print') }}" class="btn btn-secondary">Open Printable Summary</a>
    </div>
</div>

@if (session('status'))
    <div class="form-success">{{ session('status') }}</div>
@endif

<div class="content-grid two-columns">
    <section class="card">
        <div class="section-heading">
            <div>
                <h2>Disaster Report Records</h2>
                <p class="muted">Submitted disaster reports from the mdrrmo database.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Report ID</th>
                        <th>Event</th>
                        <th>Barangay</th>
                        <th>Type</th>
                        <th>Severity</th>
                        <th>Families</th>
                        <th>Household Members</th>
                        <th>Structures</th>
                        <th>Location</th>
                        <th>Submitted By</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td>{{ $report['id'] }}</td>
                            <td>{{ $report['event'] }}</td>
                            <td>{{ $report['barangay'] }}</td>
                            <td>{{ $report['type'] }}</td>
                            <td>{{ $report['severity'] }}</td>
                            <td>{{ $report['families'] }}</td>
                            <td>{{ $report['household_members'] }}</td>
                            <td>{{ $report['houses'] }}</td>
                            <td>{{ $report['coordinates'] }}</td>
                            <td>{{ $report['submitted_by'] }}</td>
                            <td>{{ $report['status'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11">No disaster reports found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card">
        <div class="section-heading">
            <div>
                <h2>New Disaster Report</h2>
                <p class="muted">Create a database record with incident details and geotagged location.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('reports.store') }}" class="form-grid">
            @csrf
            @if ($errors->any())
                <div class="form-error">{{ $errors->first() }}</div>
            @endif
            <div>
                <label>Barangay</label>
                <select name="barangay_id" required>
                    @foreach($barangays as $barangay)
                        <option value="{{ $barangay->barangay_id }}">{{ $barangay->barangay_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Disaster Type</label>
                <input name="disaster_type" value="{{ old('disaster_type') }}" placeholder="Flood" required>
            </div>
            <div>
                <label>Severity</label>
                <select name="damage_severity" required>
                    <option value="minor">Minor</option>
                    <option value="moderate">Moderate</option>
                    <option value="severe">Severe</option>
                </select>
            </div>
            <div>
                <label>Incident Date and Time</label>
                <input type="datetime-local" name="incident_datetime" value="{{ old('incident_datetime') }}" required>
            </div>
            <div>
                <label>Affected Families</label>
                <input type="number" name="affected_families" min="0" value="{{ old('affected_families', 0) }}">
            </div>
            <div>
                <label>Affected Structures</label>
                <input type="number" name="affected_structures" min="0" value="{{ old('affected_structures', 0) }}">
            </div>
            <div>
                <label>Latitude</label>
                <input name="latitude" value="{{ old('latitude') }}" placeholder="6.75520000" required>
            </div>
            <div>
                <label>Longitude</label>
                <input name="longitude" value="{{ old('longitude') }}" placeholder="125.20510000" required>
            </div>
            <div>
                <label>Road Segment</label>
                <input name="road_segment" value="{{ old('road_segment') }}">
            </div>
            <div>
                <label>Sitio/Purok</label>
                <input name="sitio_purok" value="{{ old('sitio_purok') }}">
            </div>
            <div class="full-span">
                <label>Description</label>
                <textarea name="description" rows="4">{{ old('description') }}</textarea>
            </div>
            <div class="full-span">
                <div class="section-heading compact-heading">
                    <div>
                        <h2>Affected Family Details</h2>
                        <p class="muted">Add each affected family and the number of people in that household.</p>
                    </div>
                    <button type="button" class="btn btn-secondary" id="add-family-row">Add Family</button>
                </div>
                <div class="family-entry-list" id="family-entry-list">
                    <div class="family-entry-row">
                        <div>
                            <label>Family Head / Affected Family Name</label>
                            <input name="families[0][family_head_name]" placeholder="Juan Dela Cruz">
                        </div>
                        <div>
                            <label>Household Members</label>
                            <input type="number" name="families[0][household_members]" min="1" value="1">
                        </div>
                        <div>
                            <label>Contact Number</label>
                            <input name="families[0][contact_number]">
                        </div>
                        <div>
                            <label>Evacuation Status</label>
                            <select name="families[0][evacuation_status]">
                                <option value="">Not specified</option>
                                <option value="Evacuated">Evacuated</option>
                                <option value="At home">At home</option>
                                <option value="Needs rescue">Needs rescue</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Report</button>
        </form>
    </section>
</div>

@endsection

@section('scripts')
<script>
    const familyList = document.getElementById('family-entry-list');
    const addFamilyButton = document.getElementById('add-family-row');
    let familyIndex = 1;

    addFamilyButton?.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'family-entry-row';
        row.innerHTML = `
            <div>
                <label>Family Head / Affected Family Name</label>
                <input name="families[${familyIndex}][family_head_name]" placeholder="Juan Dela Cruz">
            </div>
            <div>
                <label>Household Members</label>
                <input type="number" name="families[${familyIndex}][household_members]" min="1" value="1">
            </div>
            <div>
                <label>Contact Number</label>
                <input name="families[${familyIndex}][contact_number]">
            </div>
            <div>
                <label>Evacuation Status</label>
                <select name="families[${familyIndex}][evacuation_status]">
                    <option value="">Not specified</option>
                    <option value="Evacuated">Evacuated</option>
                    <option value="At home">At home</option>
                    <option value="Needs rescue">Needs rescue</option>
                </select>
            </div>
        `;
        familyList.appendChild(row);
        familyIndex += 1;
    });
</script>
@endsection
