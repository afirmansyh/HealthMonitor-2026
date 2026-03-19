@extends('layouts.page')

@section('title', 'Cek Kebutuhan Air Harian')

@section('content')
<!-- Section Title -->
<div class="container section-title" data-aos="fade-up" id="ceksehat">
  <h2 class="text-success">Cek Kebutuhan Air Harian</h2>
  <p>Hitung kebutuhan air harianmu berdasarkan berat badan untuk menjaga tubuh tetap sehat dan terhidrasi dengan baik.</p>
</div>

<div class="container">
  <div class="row justify-content-center gy-4">
    <div class="col-md-6">
      <div class="card shadow p-4 bg-light">
        <h5 class="mb-3 text-center text-success"><b>KALKULATOR KEBUTUHAN AIR</b></h5>

        <!-- Form Input -->
        <form id="airForm" onsubmit="hitungAir(event)">
          <div class="mb-3">
            <label for="berat" class="form-label fw-bold text-success">Berat Badan (kg)</label>
            <input type="number" class="form-control" id="berat" placeholder="Masukkan berat badan kamu" required>
          </div>

          <div class="text-center">
            <button type="submit" class="btn btn-success w-100 fw-bold">Hitung Kebutuhan Air</button>
          </div>
        </form>

        <hr>

        <!-- Hasil -->
        <div id="hasil" class="mt-3 text-center" style="display: none;">
          <h5 class="fw-bold text-success">Hasil Perhitungan</h5>
          <p class="fs-4"><span id="nilaiAir"></span> liter per hari</p>
          <p id="pesan" class="fw-semibold text-success"></p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Script Perhitungan Air -->
<script>
  function hitungAir(event) {
    event.preventDefault();
    const berat = parseFloat(document.getElementById('berat').value);

    if (berat <= 0 || isNaN(berat)) {
      alert('Masukkan berat badan yang valid!');
      return;
    }

    // Rumus: 35 ml air per kg berat badan
    const kebutuhanMl = berat * 35;
    const kebutuhanLiter = kebutuhanMl / 1000;

    let pesan = '';

    if (kebutuhanLiter < 1.5) {
      pesan = 'Kebutuhan airmu tergolong sedikit, pastikan cukup minum air setiap hari.';
    } else if (kebutuhanLiter >= 1.5 && kebutuhanLiter <= 2.5) {
      pesan = 'Kebutuhan airmu normal. Pertahankan pola minum yang baik!';
    } else {
      pesan = 'Kamu membutuhkan cukup banyak air, pastikan asupan cairanmu tercukupi.';
    }

    document.getElementById('hasil').style.display = 'block';
    document.getElementById('nilaiAir').textContent = kebutuhanLiter.toFixed(2);
    document.getElementById('pesan').textContent = pesan;
  }
</script>
@endsection