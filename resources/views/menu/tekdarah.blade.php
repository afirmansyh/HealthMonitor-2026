@extends('layouts.page')

@section('title', 'Cek Tekanan Darah')

@section('content')
<!-- Section Title -->
<div class="container section-title" data-aos="fade-up" id="ceksehat">
  <h2 class="text-success">Cek Tekanan Darah</h2>
  <p>Masukkan tekanan darah sistolik dan diastolik kamu untuk mengetahui apakah tekanan darahmu normal, rendah, atau tinggi.</p>
</div>

<div class="container">
  <div class="row justify-content-center gy-4">
    <div class="col-md-6">
      <div class="card shadow p-4 bg-light">
        <h5 class="mb-3 text-center text-success"><b>KALKULATOR TEKANAN DARAH</b></h5>

        <!-- Form Input -->
        <form id="tekananForm" onsubmit="cekTekanan(event)">
          <div class="mb-3">
            <label for="sistolik" class="form-label fw-bold text-success">Tekanan Sistolik (mmHg)</label>
            <input type="number" class="form-control" id="sistolik" placeholder="Masukkan tekanan sistolik (contoh: 120)" required>
          </div>

          <div class="mb-3">
            <label for="diastolik" class="form-label fw-bold text-success">Tekanan Diastolik (mmHg)</label>
            <input type="number" class="form-control" id="diastolik" placeholder="Masukkan tekanan diastolik (contoh: 80)" required>
          </div>

          <div class="text-center">
            <button type="submit" class="btn btn-success w-100 fw-bold">Cek Tekanan Darah</button>
          </div>
        </form>

        <hr>

        <!-- Hasil -->
        <div id="hasil" class="mt-3 text-center" style="display: none;">
          <h5 class="fw-bold text-success">Hasil Pemeriksaan</h5>
          <p class="fs-4">Sistolik: <span id="nilaiSistolik"></span> mmHg | Diastolik: <span id="nilaiDiastolik"></span> mmHg</p>
          <p id="kategori" class="fw-semibold text-success"></p>
          <p id="penjelasan" class="text-dark"></p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Script Cek Tekanan Darah -->
<script>
  function cekTekanan(event) {
    event.preventDefault();

    const sistolik = parseFloat(document.getElementById('sistolik').value);
    const diastolik = parseFloat(document.getElementById('diastolik').value);

    if (isNaN(sistolik) || isNaN(diastolik) || sistolik <= 0 || diastolik <= 0) {
      alert('Masukkan nilai tekanan darah yang valid!');
      return;
    }

    let kategori = '';
    let penjelasan = '';

    // Kategori tekanan darah berdasarkan WHO
    if (sistolik < 90 || diastolik < 60) {
      kategori = 'Tekanan darah rendah (Hipotensi)';
      penjelasan = 'Kondisi ini bisa menyebabkan pusing atau lemas. Pastikan kamu cukup minum air dan konsumsi makanan bergizi.';
    } 
    else if (sistolik >= 90 && sistolik <= 120 && diastolik >= 60 && diastolik <= 80) {
      kategori = 'Tekanan darah normal';
      penjelasan = 'Tekanan darahmu normal, pertahankan pola hidup sehat dengan olahraga dan makan seimbang.';
    } 
    else if ((sistolik > 120 && sistolik <= 139) || (diastolik > 80 && diastolik <= 89)) {
      kategori = 'Pra-hipertensi (Perlu waspada)';
      penjelasan = 'Tekanan darah sedikit di atas normal. Kurangi konsumsi garam dan rutin berolahraga.';
    } 
    else if ((sistolik >= 140 && sistolik <= 159) || (diastolik >= 90 && diastolik <= 99)) {
      kategori = 'Hipertensi Tahap 1 (Sedang)';
      penjelasan = 'Tekanan darah cukup tinggi. Disarankan untuk mulai mengatur pola makan, istirahat cukup, dan periksa tekanan darah secara rutin.';
    } 
    else if (sistolik >= 160 || diastolik >= 100) {
      kategori = 'Hipertensi Tahap 2 (Tinggi)';
      penjelasan = 'Tekanan darahmu tinggi dan berisiko terhadap jantung dan ginjal. Segera konsultasikan dengan dokter untuk pemeriksaan lebih lanjut.';
    } 
    else {
      kategori = 'Nilai tidak dikenali, periksa kembali input kamu.';
      penjelasan = '';
    }

    document.getElementById('hasil').style.display = 'block';
    document.getElementById('nilaiSistolik').textContent = sistolik;
    document.getElementById('nilaiDiastolik').textContent = diastolik;
    document.getElementById('kategori').textContent = kategori;
    document.getElementById('penjelasan').textContent = penjelasan;
  }
</script>
@endsection