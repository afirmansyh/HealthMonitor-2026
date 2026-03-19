@extends('layouts.page')

@section('title', 'Kalkulator Umum')

@section('content')
<!-- Section Title -->
<div class="container section-title" data-aos="fade-up" id="ceksehat">
  <h2 class="text-success">Cek Berat Badan Ideal</h2>
  <p>Hitung Indeks Massa Tubuh (IMT) kamu untuk mengetahui apakah berat badanmu termasuk ideal, kurang, atau berlebih.</p>
</div>

<div class="container">
  <div class="row justify-content-center gy-4">
    <div class="col-md-6">
      <div class="card shadow p-4 bg-light">
        <h5 class="mb-3 text-center text-success"><b>KALKULATOR IMT (Indeks Massa Tubuh)</b></h5>

        <!-- Form Input -->
        <form id="imtForm" onsubmit="hitungIMT(event)">
          <div class="mb-3">
            <label for="berat" class="form-label fw-bold text-success">Berat Badan (kg)</label>
            <input type="number" class="form-control" id="berat" placeholder="Masukkan berat badan" required>
          </div>

          <div class="mb-3">
            <label for="tinggi" class="form-label fw-bold text-success">Tinggi Badan (cm)</label>
            <input type="number" class="form-control" id="tinggi" placeholder="Masukkan tinggi badan" required>
          </div>

          <div class="text-center">
            <button type="submit" class="btn btn-success w-100 fw-bold">Hitung IMT</button>
          </div>
        </form>

        <hr>

        <!-- Hasil -->
        <div id="hasil" class="mt-3 text-center" style="display: none;">
          <h5 class="fw-bold text-success">Hasil Perhitungan</h5>
          <p class="fs-4"><span id="nilaiIMT"></span> Kg/m2</p>
          <p id="kategoriIMT" class="fw-semibold text-success"></p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Script IMT -->
<script>
  function hitungIMT(event) {
    event.preventDefault();
    const berat = parseFloat(document.getElementById('berat').value);
    const tinggiCm = parseFloat(document.getElementById('tinggi').value);
    const tinggiM = tinggiCm / 100;

    if (tinggiM <= 0 || berat <= 0) {
      alert('Masukkan nilai berat dan tinggi yang valid!');
      return;
    }

    const imt = berat / (tinggiM * tinggiM);
    let kategori = '';

    if (imt < 18.5) {
      kategori = 'Berat badan kurang';
    } else if (imt >= 18.5 && imt < 24.9) {
      kategori = 'Berat badan ideal';
    } else if (imt >= 25 && imt < 29.9) {
      kategori = 'Kelebihan berat badan';
    } else {
      kategori = 'Obesitas';
    }

    document.getElementById('hasil').style.display = 'block';
    document.getElementById('nilaiIMT').textContent = imt.toFixed(1);
    document.getElementById('kategoriIMT').textContent = kategori;
  }
</script>
@endsection