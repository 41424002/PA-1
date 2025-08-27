@extends('layouts.main')

@section('content')
<div class="content-wrapper">
  <!-- Welcome Card -->
  <div class="row justify-content-center mb-4">
    <div class="col-lg-10">
      <div class="card bg-primary text-white shadow">
        <div class="card-body">
          <h2 class="mb-3">Selamat Datang, Admin 👋</h2>
          <p class="lead mb-0">
            Berikut adalah ringkasan informasi terkini dari sistem manajemen hotel.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Room Status Cards -->
  <div class="row justify-content-center">
    <!-- Room Statistics -->
    <div class="col-lg-10 mb-4">
      <div class="row g-3">
        <!-- Available Rooms Stats -->
        <div class="col-md-6">
          <div class="card border-left-success shadow h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                  <h6 class="text-success fw-bold text-uppercase mb-1">Kamar Tersedia</h6>
                  <h2 class="mb-0 fw-bold">{{ count($availableRooms) }}</h2>
                </div>
                <div class="rounded-circle bg-success bg-opacity-10 p-3">
                  <i class="bi bi-door-open-fill text-success fs-1"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Unavailable Rooms Stats -->
        <div class="col-md-6">
          <div class="card border-left-danger shadow h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                  <h6 class="text-danger fw-bold text-uppercase mb-1">Kamar Tidak Tersedia</h6>
                  <h2 class="mb-0 fw-bold">{{ count($unavailableRooms) }}</h2>
                </div>
                <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                  <i class="bi bi-door-closed-fill text-danger fs-1"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Available Rooms Details -->
    <div class="col-lg-5 mb-4">
      <div class="card shadow h-100">
        <div class="card-header bg-success text-white py-3">
          <h6 class="m-0 font-weight-bold">Detail Kamar Tersedia</h6>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Nama Kamar</th>
                  <th>Tipe</th>
                  <th>Harga</th>
                </tr>
              </thead>
              <tbody>
                @foreach($availableRooms as $room)
                <tr>
                  <td><i class="bi bi-door-open text-success me-2"></i>{{ $room->title }}</td>
                  <td>{{ $room->rooms_type }}</td>
                  <td>Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Unavailable Rooms Details -->
    <div class="col-lg-5 mb-4">
      <div class="card shadow h-100">
        <div class="card-header bg-danger text-white py-3">
          <h6 class="m-0 font-weight-bold">Detail Kamar Tidak Tersedia</h6>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Nama Kamar</th>
                  <th>Tipe</th>
                  <th>Harga</th>
                </tr>
              </thead>
              <tbody>
                @foreach($unavailableRooms as $room)
                <tr>
                  <td><i class="bi bi-door-closed text-danger me-2"></i>{{ $room->title }}</td>
                  <td>{{ $room->rooms_type }}</td>
                  <td>Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Today's Bookings -->
    <div class="col-lg-10">
      <div class="card shadow mb-4">
        <div class="card-header bg-info text-white">
          <h5 class="m-0 font-weight-bold">Booking Hari Ini</h5>
          <small class="text-white-50">{{ now()->format('d F Y') }} - Total: {{ count($todayBookings) }} Booking</small>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Waktu Booking</th>
                  <th>Nama Customer</th>
                  <th>Kamar</th>
                  <th>Check-in</th>
                  <th>Check-out</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse($todayBookings as $booking)
                <tr>
                  <td>{{ $booking->created_at->format('H:i') }}</td>
                  <td>{{ $booking->nama_customer }}</td>
                  <td>{{ $booking->room->title ?? 'Kamar dihapus' }}</td>
                  <td>{{ date('d/m/Y', strtotime($booking->checkIn_date)) }}</td>
                  <td>{{ date('d/m/Y', strtotime($booking->checkOut_date)) }}</td>
                  <td>
                    <span class="badge bg-{{ $booking->status == 'confirmed' ? 'success' : 'warning' }}">
                      {{ ucfirst($booking->status ?? 'pending') }}
                    </span>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center text-muted">
                    Belum ada booking untuk hari ini
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('styles')
<style>
  .border-left-success {
    border-left: 5px solid #1cc88a !important;
  }
  .border-left-danger {
    border-left: 5px solid #e74a3b !important;
  }
  .card {
    transition: all 0.3s ease;
  }
  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 2rem rgba(0, 0, 0, 0.15) !important;
  }
  .table-responsive {
    overflow-y: auto;
    max-height: 300px;
  }
  .badge {
    font-weight: 500;
    padding: 0.5em 1em;
  }
  .bg-opacity-10 {
    opacity: 0.1;
  }
  .fs-1 {
    font-size: 2rem !important;
  }
  .fw-bold {
    font-weight: 600 !important;
  }
  .card-header {
    border-bottom: 0;
  }
  .table-hover tbody tr:hover {
    background-color: rgba(0,0,0,.02);
  }
</style>
@endpush
@endsection
