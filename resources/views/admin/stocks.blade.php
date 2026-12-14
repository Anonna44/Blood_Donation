@include('shared.header', ['title' => 'Blood Bank Stock | Smart Blood Donor'])

<h3 class="fw-bold mb-4"><i class="fas fa-warehouse text-danger me-2"></i> Blood Bank Inventory</h3>

<div class="card shadow-sm border-0 rounded-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Blood Group</th>
                    <th>Units Available</th>
                    <th>Low-Stock Threshold</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stocks as $stock)
                <tr>
                    <td><span class="badge badge-blood-{{ $stock->blood_group }} fs-6">{{ $stock->blood_group }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('admin.stock.update', $stock->id) }}" class="d-flex gap-2 align-items-center">
                            @csrf
                            <input type="number" name="units_available" value="{{ $stock->units_available }}" class="form-control form-control-sm" style="width:90px" min="0">
                            <input type="number" name="min_threshold" value="{{ $stock->min_threshold }}" class="form-control form-control-sm" style="width:90px" min="0">
                            <button class="btn btn-sm btn-primary">Save</button>
                        </form>
                    </td>
                    <td class="text-muted small">{{ $stock->min_threshold }} units</td>
                    <td>
                        @if($stock->isLow())
                            <span class="badge bg-danger">Low Stock</span>
                        @else
                            <span class="badge bg-success">OK</span>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $stock->updated_at?->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@include('shared.footer')