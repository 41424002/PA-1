<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Kamar - {{ $detail->title }}</title>
  <link rel="stylesheet" href="{{ asset('css/room.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    .badge {
      padding: 5px 10px;
      border-radius: 4px;
      font-weight: 600;
      font-size: 0.9em;
    }
    .badge-success {
      background-color: #28a745;
      color: white;
    }
    .badge-danger {
      background-color: #dc3545;
      color: white;
    }
    .alert {
      padding: 15px 20px;
      border-radius: 8px;
      margin: 20px 0;
      font-size: 1em;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .alert-danger {
      background-color: #fff5f5;
      color: #dc3545;
      border: 1px solid #ffa7a7;
    }
    .alert i {
      font-size: 1.2em;
    }
    .btn-book {
      opacity: 1;
      transition: opacity 0.3s;
    }
    .btn-book:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }
    .booking-form {
      margin-top: 20px;
    }
    .date-inputs {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-bottom: 20px;
    }
    .form-group {
      display: flex;
      flex-direction: column;
    }
    .form-group label {
      margin-bottom: 5px;
      color: #555;
      font-size: 0.9em;
      display: flex;
      align-items: center;
      gap: 5px;
    }
    .form-control {
      padding: 8px 12px;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-size: 0.95em;
      transition: border-color 0.3s;
    }
    .form-control:focus {
      border-color: #4CAF50;
      outline: none;
    }
    .form-control::-webkit-calendar-picker-indicator {
      cursor: pointer;
    }
    .room-card {
      position: relative;
      padding-bottom: 60px; /* Tambahan ruang untuk tombol kembali */
    }
    .back-button {
      position: absolute;
      bottom: 10px;
      left: 10px;
      text-decoration: none;
      font-weight: 600;
      color: #333;
      background-color: #f0f0f0;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background-color 0.3s ease;
      font-size: 0.95em;
    }
    .back-button:hover {
      background-color: #e0e0e0;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Header -->
    <header class="room-header">
      <h1 class="room-heading">{{ $detail->title }}</h1>
    </header>

    <!-- Room Details -->
    <section class="room-container">
      <div class="room-card">
        <div class="image-wrapper">
          @if($detail->picture)
            <img src="{{ asset('storage/' . $detail->picture) }}" alt="{{ $detail->title }}" class="room-img" loading="lazy" onerror="this.src='{{ asset('images/room-default.jpg') }}'" />
          @else
            <img src="{{ asset('images/room-default.jpg') }}" alt="{{ $detail->title }}" class="room-img" />
          @endif
        </div>
        <h2 class="room-title">
          <i class="fas fa-hotel"></i>
          {{ $detail->title }}
        </h2>

        <!-- Tombol kembali di dalam card -->
        <a href="javascript:history.back()" class="back-button">&#8592; Kembali</a>
      </div>

      <div class="room-info">
        <div class="info-group">
          <h3 class="info-title"><i class="fas fa-info-circle"></i> Deskripsi</h3>
          <p>{{ $detail->description ?? 'Deskripsi belum tersedia.' }}</p>
        </div>
        
        <div class="info-group">
          <h3 class="info-title"><i class="fas fa-bed"></i> Tipe Kamar</h3>
          <p>{{ $detail->rooms_type ?? 'Tipe kamar belum tersedia.' }}</p>
        </div>
        
        <div class="info-group">
          <h3 class="info-title"><i class="fas fa-users"></i> Kapasitas</h3>
          <p>{{ $detail->kapasitas ?? 'Tidak diketahui' }} Orang</p>
        </div>
        
        <div class="info-group">
          <h3 class="info-title"><i class="fas fa-check-circle"></i> Status</h3>
          <p>
            <span class="badge {{ $detail->status == 'tersedia' ? 'badge-success' : 'badge-danger' }}">
              {{ ucfirst($detail->status) }}
            </span>
          </p>
        </div>
        
        <div class="info-group">
          <h3 class="info-title"><i class="fas fa-tag"></i> Harga</h3>
          <p class="price">Rp {{ number_format($detail->price, 0, ',', '.') }} <span class="per-night">/ malam</span></p>
        </div>

        {{-- Data for Wa --}}
        @if($detail->status == 'tidak tersedia')
          <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            Maaf, kamar ini sedang tidak tersedia. Silakan pilih kamar lain.
          </div>
        @else
          @if(Auth::check())
            <form action="{{ route('book.now') }}" method="POST" class="booking-form">
              @csrf
              <input type="hidden" name="name" value="{{ Auth::user()->name }}">
              <input type="hidden" name="id_user" value="{{ Auth::user()->id }}">
              <input type="hidden" name="kamar" value="{{ $detail->title }}">
              <input type="hidden" name="id_kamar" value="{{ $detail->id }}">
              
              <div class="date-inputs">
                <div class="form-group">
                  <label for="checkin"><i class="fas fa-calendar-alt"></i> Check-in</label>
                  <input 
                    type="date" 
                    id="checkin" 
                    name="checkin" 
                    class="form-control" 
                    required
                    min="{{ date('Y-m-d') }}"
                    value="{{ date('Y-m-d') }}"
                  >
                </div>
                
                <div class="form-group">
                  <label for="checkout"><i class="fas fa-calendar-alt"></i> Check-out</label>
                  <input 
                    type="date" 
                    id="checkout" 
                    name="checkout" 
                    class="form-control" 
                    required
                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                    value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                  >
                </div>
              </div>

              <button type="submit" class="btn-book">
                <img src="{{ asset('images/whatsapp icon.png') }}" alt="WhatsApp Icon" />
                Book Now
              </button>
            </form>
          @else
            <a href="{{ route('login') }}" class="btn-book">
              <img src="{{ asset('images/whatsapp icon.png') }}" alt="WhatsApp Icon" />
              Silakan Login untuk Booking
            </a>
          @endif
        @endif
      </div>
    </section>

    <!-- JavaScript -->
    <script>
      const isUserLoggedIn = {!! json_encode(Auth::check()) !!};
      
      // Validasi tanggal check-in dan check-out
      const checkinInput = document.getElementById('checkin');
      const checkoutInput = document.getElementById('checkout');

      if (checkinInput && checkoutInput) {
        checkinInput.addEventListener('change', function() {
          // Set minimum check-out date to one day after check-in
          const checkinDate = new Date(this.value);
          const minCheckoutDate = new Date(checkinDate);
          minCheckoutDate.setDate(minCheckoutDate.getDate() + 1);
          
          checkoutInput.min = minCheckoutDate.toISOString().split('T')[0];
          
          // If check-out date is before new minimum, update it
          if (new Date(checkoutInput.value) <= new Date(this.value)) {
            checkoutInput.value = minCheckoutDate.toISOString().split('T')[0];
          }
        });
      }
    </script>
  </div>
</body>
</html>
